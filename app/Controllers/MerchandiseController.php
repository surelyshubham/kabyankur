<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Models/Merchandise.php';
require_once APP_PATH . '/Services/CashfreeService.php';

/**
 * Merchandise Store Controller (Student Portal Store & Admin Product/Order Manager)
 */
class MerchandiseController extends Controller
{
    public function studentIndex(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId((int)Auth::id());
        $products = Merchandise::allProducts(true);
        $orders = $student ? Merchandise::studentOrders((int)$student['id']) : [];

        $this->view('student/merchandise', [
            'pageTitle' => Language::current() === 'en' ? 'Academy Merchandise' : 'অ্যাকাডেমি মার্চেন্ডাইজ',
            'student' => $student,
            'products' => $products,
            'orders' => $orders,
        ], 'layouts/student');
    }

    public function studentOrder(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/merchandise'));
        }

        $student = Student::findByUserId((int)Auth::id());
        if (!$student) {
            $this->redirect(base_url('student/dashboard'));
        }

        $selectedIds = $_POST['product_ids'] ?? [];
        $sizes = $_POST['sizes'] ?? [];
        $quantities = $_POST['quantities'] ?? [];

        $selections = [];
        foreach ((array)$selectedIds as $pid) {
            $pidInt = (int)$pid;
            if ($pidInt <= 0) {
                continue;
            }
            $selections[] = [
                'product_id' => $pidInt,
                'size_label' => sanitize($sizes[$pidInt] ?? 'Standard'),
                'quantity' => max(1, (int)($quantities[$pidInt] ?? 1)),
            ];
        }

        if (empty($selections)) {
            flash('error', Language::current() === 'en' ? 'Please select at least one merchandise item.' : 'অনুগ্রহ করে অন্তত একটি পণ্য নির্বাচন করুন।');
            $this->redirect(base_url('student/merchandise'));
        }

        $shippingAddress = sanitize($_POST['shipping_address'] ?? '') ?: (string)($student['address'] ?? '');
        $phone = sanitize($_POST['phone_whatsapp'] ?? '') ?: (string)($student['phone_whatsapp'] ?? '');

        $cf = new CashfreeService();
        $order = Merchandise::createOrder([
            'student_id' => (int)$student['id'],
            'user_id' => (int)Auth::id(),
            'order_source' => 'portal',
            'payment_method' => $cf->isConfigured() ? 'cashfree' : 'manual',
            'shipping_address' => $shippingAddress,
            'phone_whatsapp' => $phone,
        ], $selections);

        if (!$order) {
            flash('error', Language::current() === 'en' ? 'Could not create order.' : 'অর্ডার তৈরি করা যায়নি।');
            $this->redirect(base_url('student/merchandise'));
        }

        if ($cf->isConfigured()) {
            $cfResp = $cf->createOrder([
                'order_id' => $order['cashfree_order_id'],
                'amount' => $order['total_amount'],
                'customer_id' => 'STU_' . $student['id'],
                'customer_name' => $student['name_en'] ?: $student['name_bn'],
                'customer_email' => $student['email'],
                'customer_phone' => $phone,
                'return_url' => base_url('student/merchandise/return?order_id={order_id}'),
                'notify_url' => base_url('api/cashfree/merchandise-webhook'),
            ]);
            if (!empty($cfResp['payment_session_id'])) {
                $this->view('student/merchandise_checkout', [
                    'pageTitle' => Language::current() === 'en' ? 'Merchandise Payment' : 'মার্চেন্ডাইজ পেমেন্ট',
                    'student' => $student,
                    'order' => $order,
                    'paymentSessionId' => $cfResp['payment_session_id'],
                    'isProduction' => $cf->isProduction(),
                ], 'layouts/student');
                return;
            }
        }

        flash(
            'success',
            (Language::current() === 'en'
                ? 'Order placed (' . $order['order_no'] . '). Total: ₹' . number_format((float)$order['total_amount'], 0) . '. Please complete payment or wait for admin confirmation.'
                : 'অর্ডার সফলভাবে গৃহীত হয়েছে (' . $order['order_no'] . ')। মোট মূল্য: ₹' . format_num_lang((int)$order['total_amount']) . '।')
        );
        $this->redirect(base_url('student/merchandise'));
    }

    public function cashfreeReturn(): void
    {
        Auth::requireRole('student');
        $cfOrderId = sanitize($_GET['order_id'] ?? '');
        if ($cfOrderId !== '') {
            $cf = new CashfreeService();
            $info = $cf->getOrder($cfOrderId);
            if (($info['order_status'] ?? '') === 'PAID') {
                Merchandise::markPaidByCashfree($cfOrderId, (string)($info['cf_order_id'] ?? ''));
                flash('success', Language::current() === 'en' ? 'Payment verified! Your merchandise order is confirmed.' : 'পেমেন্ট সম্পন্ন হয়েছে! আপনার অর্ডার কনফার্ম হয়েছে।');
            } else {
                flash('error', Language::current() === 'en' ? 'Payment is pending or incomplete.' : 'পেমেন্ট এখনো সম্পন্ন হয়নি।');
            }
        }
        $this->redirect(base_url('student/merchandise'));
    }

    public function cashfreeWebhook(): void
    {
        $rawBody = (string)file_get_contents('php://input');
        $ts = $_SERVER['HTTP_X_WEBHOOK_TIMESTAMP'] ?? '';
        $sig = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';
        $cf = new CashfreeService();
        if ($cf->isConfigured() && !$cf->verifyWebhookSignature($rawBody, $ts, $sig)) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid signature']);
            return;
        }
        $payload = json_decode($rawBody, true);
        $orderId = $payload['data']['order']['order_id'] ?? '';
        $status = $payload['data']['payment']['payment_status'] ?? '';
        if ($orderId !== '' && $status === 'SUCCESS') {
            Merchandise::markPaidByCashfree($orderId, (string)($payload['data']['payment']['cf_payment_id'] ?? ''));
        }
        header('Content-Type: application/json');
        echo json_encode(['ok' => true]);
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $products = Merchandise::allProducts(false);
        $orders = Merchandise::allOrders();

        $this->view('admin/merchandise', [
            'pageTitle' => Language::current() === 'en' ? 'Merchandise Manager' : 'মার্চেন্ডাইজ ম্যানেজার',
            'products' => $products,
            'orders' => $orders,
        ], 'layouts/admin');
    }

    public function adminSaveProduct(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/merchandise'));
        }
        Merchandise::saveProduct($_POST, $_FILES['image_file'] ?? null);
        flash('success', Language::current() === 'en' ? 'Merchandise product saved.' : 'মার্চেন্ডাইজ পণ্য সংরক্ষিত হয়েছে।');
        $this->redirect(base_url('admin/merchandise'));
    }

    public function adminToggleProduct(string $id): void
    {
        Auth::requireRole('admin');
        Merchandise::toggleProduct((int)$id);
        flash('success', Language::current() === 'en' ? 'Product status updated.' : 'পণ্যের স্ট্যাটাস আপডেট হয়েছে।');
        $this->redirect(base_url('admin/merchandise'));
    }

    public function adminUpdateOrder(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/merchandise'));
        }
        $orderId = (int)($_POST['order_id'] ?? 0);
        if ($orderId > 0) {
            Merchandise::updateFulfillment($orderId, $_POST);
            flash('success', Language::current() === 'en' ? 'Order updated.' : 'অর্ডার আপডেট হয়েছে।');
        }
        $this->redirect(base_url('admin/merchandise'));
    }
}
