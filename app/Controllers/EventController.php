<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Event.php';
require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Models/Gallery.php';
require_once APP_PATH . '/Services/CashfreeService.php';

/**
 * Public & Admin Events Controller (with Cashfree Auto-Payment)
 */
class EventController extends Controller
{
    public function index(): void
    {
        $this->view('public/events/index', [
            'pageTitle' => Language::current() === 'en' ? 'Events & Workshops' : 'অনুষ্ঠান ও কর্মশালা',
            'grouped' => Event::getGroupedPublicEvents(),
        ], 'public');
    }

    public function show(string $slug): void
    {
        $event = Event::findBySlug($slug);
        if (!$event || !$event['is_published']) {
            http_response_code(404);
            exit('Event not found');
        }

        $student = Auth::check() && Auth::role() === 'student' ? Student::findByUserId(Auth::id()) : null;
        $confirmedReg = null;
        if ($student) {
            $pdo = Database::getInstance()->getConnection();
            $st = $pdo->prepare("SELECT * FROM event_registrations WHERE event_id = :eid AND attendee_email = :em AND payment_status IN ('free','paid') LIMIT 1");
            $st->execute(['eid' => (int)$event['id'], 'em' => $student['email']]);
            $confirmedReg = $st->fetch() ?: null;
        } elseif (!empty($_SESSION['confirmed_event_reg_' . $event['id']])) {
            $confirmedReg = $_SESSION['confirmed_event_reg_' . $event['id']];
        }

        $this->view('public/events/show', [
            'pageTitle' => Language::field($event, 'title'),
            'event' => $event,
            'student' => $student,
            'confirmedReg' => $confirmedReg,
            'gallery' => Gallery::getForEvent((int)$event['id']),
        ], 'public');
    }

    public function register(string $slug): void
    {
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('events/' . $slug));
        }

        $event = Event::findBySlug($slug);
        if (!$event) {
            http_response_code(404);
            exit('Event not found');
        }

        $now = date('Y-m-d H:i:s');
        if ($now > $event['registration_deadline'] || $now > $event['end_datetime']) {
            flash('error', Language::current() === 'en' ? 'Registration deadline has passed.' : 'নিবন্ধনের সময়সীমা শেষ হয়েছে।');
            $this->redirect(base_url('events/' . $slug));
        }

        if (!empty($event['max_seats']) && (int)$event['registered_count'] >= (int)$event['max_seats']) {
            flash('error', Language::current() === 'en' ? 'Sorry, all seats for this event are full.' : 'দুঃখিত, এই অনুষ্ঠানের সকল আসন পূর্ণ হয়ে গেছে।');
            $this->redirect(base_url('events/' . $slug));
        }

        $student = Auth::check() && Auth::role() === 'student' ? Student::findByUserId(Auth::id()) : null;
        $res = Event::registerAttendee($event, [
            'student_id' => $student ? (int)$student['id'] : null,
            'name' => $student ? $student['name_en'] : sanitize($_POST['name'] ?? ''),
            'email' => $student ? $student['email'] : sanitize($_POST['email'] ?? ''),
            'phone' => $student ? $student['phone_whatsapp'] : sanitize($_POST['phone'] ?? ''),
            'city' => $student ? ($student['hometown_city'] ?? '') : sanitize($_POST['city'] ?? ''),
        ]);

        $reg = $res['registration'];
        if (in_array($reg['payment_status'], ['free', 'paid'], true)) {
            $_SESSION['confirmed_event_reg_' . $event['id']] = $reg;
            flash('success', Language::current() === 'en' ? 'Registration confirmed! Code: ' . $reg['registration_code'] : 'নিবন্ধন নিশ্চিত হয়েছে! কোড: ' . $reg['registration_code']);
            $this->redirect(base_url('events/' . $slug));
        }

        // Paid event: create Cashfree Order
        $cf = new CashfreeService();
        $order = $cf->createOrder([
            'order_id' => $reg['cashfree_order_id'],
            'amount' => (float)$reg['fee_applicable'],
            'customer_id' => 'EVT_' . $reg['id'],
            'customer_name' => $reg['attendee_name'],
            'customer_email' => $reg['attendee_email'],
            'customer_phone' => $reg['attendee_phone'],
            'return_url' => base_url('events/payment/return?order_id=' . urlencode($reg['cashfree_order_id']) . '&slug=' . urlencode($slug)),
            'notify_url' => base_url('api/cashfree/webhook'),
        ]);

        if ($order && !empty($order['payment_session_id'])) {
            $this->view('public/events/cashfree_checkout', [
                'pageTitle' => 'Complete Payment',
                'paymentSessionId' => $order['payment_session_id'],
                'isProd' => $cf->isProduction(),
            ], 'public');
            return;
        }

        // Cashfree keys not configured yet: show pending notice
        flash('error', Language::current() === 'en'
            ? 'Registration saved (Code: ' . $reg['registration_code'] . '). Cashfree online checkout is awaiting API keys—tutor can also confirm payment manually.'
            : 'নিবন্ধন সংরক্ষিত হয়েছে (' . $reg['registration_code'] . ')। Cashfree পেমেন্ট গেটওয়ে শীঘ্রই সক্রিয় হবে।');
        $this->redirect(base_url('events/' . $slug));
    }

    public function cashfreeReturn(): void
    {
        $orderId = sanitize($_GET['order_id'] ?? '');
        $slug = sanitize($_GET['slug'] ?? '');
        $cf = new CashfreeService();
        $order = $cf->getOrder($orderId);

        if ($order && ($order['order_status'] ?? '') === 'PAID') {
            $reg = Event::confirmOrderPaid($orderId, (string)($order['cf_order_id'] ?? 'CASHFREE'));
            if ($reg) {
                $_SESSION['confirmed_event_reg_' . $reg['event_id']] = $reg;
                flash('success', 'Payment successful! Registration confirmed: ' . $reg['registration_code']);
            }
        } else {
            flash('error', 'Payment status is pending or incomplete.');
        }

        $this->redirect(base_url($slug ? 'events/' . $slug : 'events'));
    }

    public function cashfreeWebhook(): void
    {
        $raw = file_get_contents('php://input');
        $ts = $_SERVER['HTTP_X_WEBHOOK_TIMESTAMP'] ?? '';
        $sig = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';

        $cf = new CashfreeService();
        if (!$cf->verifyWebhookSignature((string)$raw, $ts, $sig)) {
            http_response_code(401);
            exit('Invalid signature');
        }

        $data = json_decode((string)$raw, true);
        $order = $data['data']['order'] ?? [];
        if (($order['order_status'] ?? '') === 'PAID' && !empty($order['order_id'])) {
            Event::confirmOrderPaid($order['order_id'], (string)($data['data']['payment']['cf_payment_id'] ?? 'WEBHOOK'));
        }

        $this->json(['status' => 'ok']);
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/events/index', [
            'pageTitle' => Language::current() === 'en' ? 'Events & Registrations Manager' : 'অনুষ্ঠান ও নিবন্ধন ব্যবস্থাপনা',
            'events' => Event::getAllAdmin(),
            'registrations' => Event::getRegistrationsAdmin(),
        ], 'admin');
    }

    public function adminStore(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/events'));
        }

        $partners = [];
        $pNames = $_POST['partner_name'] ?? [];
        $pRoles = $_POST['partner_role'] ?? [];
        $pUrls = $_POST['partner_url'] ?? [];
        foreach ($pNames as $idx => $name) {
            $partners[] = [
                'name' => sanitize((string)$name),
                'role' => sanitize((string)($pRoles[$idx] ?? '')),
                'url' => sanitize((string)($pUrls[$idx] ?? '')),
            ];
        }

        Event::createEvent([
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'description_bn' => trim((string)($_POST['description_bn'] ?? '')),
            'description_en' => trim((string)($_POST['description_en'] ?? '')),
            'banner_url' => sanitize($_POST['banner_url'] ?? ''),
            'event_mode' => sanitize($_POST['event_mode'] ?? 'online'),
            'meet_link' => sanitize($_POST['meet_link'] ?? ''),
            'venue_address' => sanitize($_POST['venue_address'] ?? ''),
            'google_maps_url' => sanitize($_POST['google_maps_url'] ?? ''),
            'is_paid' => isset($_POST['is_paid']),
            'guest_fee' => (float)($_POST['guest_fee'] ?? 0),
            'student_fee' => (float)($_POST['student_fee'] ?? 0),
            'max_seats' => $_POST['max_seats'] ?: null,
            'start_datetime' => ($startDt = str_replace('T', ' ', sanitize($_POST['start_datetime'])) . ':00'),
            'end_datetime' => str_replace('T', ' ', sanitize($_POST['end_datetime'])) . ':00',
            'registration_deadline' => !empty($_POST['registration_deadline']) ? str_replace('T', ' ', sanitize($_POST['registration_deadline'])) . ':00' : $startDt,
        ], $partners);

        flash('success', Language::current() === 'en' ? 'Event created & published!' : 'নতুন অনুষ্ঠান প্রকাশিত হয়েছে!');
        $this->redirect(base_url('admin/events'));
    }

    public function adminMarkPaid(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/events'));
        }
        Event::markRegistrationPaidManual((int)$_POST['registration_id']);
        flash('success', 'Registration marked paid & confirmation email sent.');
        $this->redirect(base_url('admin/events'));
    }
}
