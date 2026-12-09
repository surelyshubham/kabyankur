<?php
declare(strict_types=1);

require_once APP_PATH . '/Services/MailService.php';

/**
 * Events, Multiple Partners & Registrations Model
 */
class Event
{
    public static function slugify(string $text): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text), '-'));
        return ($slug !== '' ? $slug : 'event') . '-' . substr(bin2hex(random_bytes(3)), 0, 4);
    }

    public static function getGroupedPublicEvents(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = "SELECT e.*,
                (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.payment_status IN ('free','paid')) AS registered_count
                FROM events e
                WHERE e.is_published = 1
                ORDER BY e.start_datetime ASC";
        $rows = $pdo->query($sql)->fetchAll();

        $now = date('Y-m-d H:i:s');
        $grouped = ['current' => [], 'upcoming' => [], 'past' => []];

        foreach ($rows as $r) {
            if ($r['start_datetime'] <= $now && $r['end_datetime'] >= $now) {
                $grouped['current'][] = $r;
            } elseif ($r['start_datetime'] > $now) {
                $grouped['upcoming'][] = $r;
            } else {
                $grouped['past'][] = $r;
            }
        }
        $grouped['past'] = array_reverse($grouped['past']);
        return $grouped;
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "SELECT e.*,
             (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.payment_status IN ('free','paid')) AS registered_count
             FROM events e WHERE e.slug = :slug LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        $event = $stmt->fetch();
        if (!$event) return null;

        $pStmt = $pdo->prepare('SELECT * FROM event_partners WHERE event_id = :eid ORDER BY id ASC');
        $pStmt->execute(['eid' => (int)$event['id']]);
        $event['partners'] = $pStmt->fetchAll();

        return $event;
    }

    public static function getAllAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = "SELECT e.*,
                (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id AND er.payment_status IN ('free','paid')) AS confirmed_count,
                (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS total_regs
                FROM events e ORDER BY e.id DESC";
        return $pdo->query($sql)->fetchAll();
    }

    public static function createEvent(array $data, array $partners = []): int
    {
        $pdo = Database::getInstance()->getConnection();
        $pdo->beginTransaction();
        try {
            $slug = self::slugify($data['title_en'] ?: $data['title_bn']);
            $stmt = $pdo->prepare(
                'INSERT INTO events (
                    slug, title_bn, title_en, description_bn, description_en, banner_url,
                    event_mode, meet_link, venue_address, google_maps_url,
                    is_paid, guest_fee, student_fee, max_seats,
                    start_datetime, end_datetime, registration_deadline, is_published
                ) VALUES (
                    :slug, :tbn, :ten, :dbn, :den, :burl,
                    :mode, :meet, :venue, :maps,
                    :is_paid, :gfee, :sfee, :maxs,
                    :sdate, :edate, :rdead, 1
                )'
            );
            $stmt->execute([
                'slug' => $slug,
                'tbn' => $data['title_bn'],
                'ten' => $data['title_en'] ?: null,
                'dbn' => $data['description_bn'],
                'den' => $data['description_en'] ?: null,
                'burl' => $data['banner_url'] ?: null,
                'mode' => $data['event_mode'] ?? 'online',
                'meet' => $data['meet_link'] ?: null,
                'venue' => $data['venue_address'] ?: null,
                'maps' => $data['google_maps_url'] ?: null,
                'is_paid' => !empty($data['is_paid']) ? 1 : 0,
                'gfee' => (float)($data['guest_fee'] ?? 0),
                'sfee' => (float)($data['student_fee'] ?? 0),
                'maxs' => !empty($data['max_seats']) ? (int)$data['max_seats'] : null,
                'sdate' => $data['start_datetime'],
                'edate' => $data['end_datetime'],
                'rdead' => $data['registration_deadline'],
            ]);
            $eventId = (int)$pdo->lastInsertId();

            $pStmt = $pdo->prepare('INSERT INTO event_partners (event_id, partner_name, partner_role, partner_url) VALUES (:eid, :pn, :pr, :pu)');
            foreach ($partners as $p) {
                $name = trim((string)($p['name'] ?? ''));
                if ($name === '') continue;
                $pStmt->execute([
                    'eid' => $eventId,
                    'pn' => $name,
                    'pr' => trim((string)($p['role'] ?? '')),
                    'pu' => trim((string)($p['url'] ?? '')) ?: null,
                ]);
            }

            $pdo->commit();
            return $eventId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function registerAttendee(array $event, array $data): array
    {
        $pdo = Database::getInstance()->getConnection();

        // Check existing registration
        $chk = $pdo->prepare('SELECT * FROM event_registrations WHERE event_id = :eid AND attendee_email = :em LIMIT 1');
        $chk->execute(['eid' => (int)$event['id'], 'em' => strtolower(trim($data['email']))]);
        $existing = $chk->fetch();
        if ($existing && in_array($existing['payment_status'], ['free', 'paid'], true)) {
            return ['already_registered' => true, 'registration' => $existing];
        }

        $fee = !empty($data['student_id']) ? (float)$event['student_fee'] : (float)$event['guest_fee'];
        $isPaidRequired = !empty($event['is_paid']) && $fee > 0;
        $regCode = 'EVT-' . strtoupper(bin2hex(random_bytes(4)));
        $orderId = $isPaidRequired ? ('CF_EVT_' . $event['id'] . '_' . time() . '_' . rand(100, 999)) : null;

        if ($existing) {
            $upd = $pdo->prepare(
                'UPDATE event_registrations SET fee_applicable = :fee, cashfree_order_id = :oid WHERE id = :id'
            );
            $upd->execute(['fee' => $fee, 'oid' => $orderId, 'id' => (int)$existing['id']]);
            $regId = (int)$existing['id'];
        } else {
            $ins = $pdo->prepare(
                'INSERT INTO event_registrations (
                    event_id, student_id, attendee_type, attendee_name, attendee_email, attendee_phone, city,
                    fee_applicable, payment_status, cashfree_order_id, registration_code
                 ) VALUES (
                    :eid, :sid, :atype, :aname, :aemail, :aphone, :city,
                    :fee, :pstat, :oid, :rcode
                 )'
            );
            $ins->execute([
                'eid' => (int)$event['id'],
                'sid' => !empty($data['student_id']) ? (int)$data['student_id'] : null,
                'atype' => !empty($data['student_id']) ? 'student' : 'guest',
                'aname' => $data['name'],
                'aemail' => strtolower(trim($data['email'])),
                'aphone' => $data['phone'],
                'city' => $data['city'] ?? '',
                'fee' => $fee,
                'pstat' => $isPaidRequired ? 'pending' : 'free',
                'oid' => $orderId,
                'rcode' => $regCode,
            ]);
            $regId = (int)$pdo->lastInsertId();
        }

        $rStmt = $pdo->prepare('SELECT * FROM event_registrations WHERE id = :id LIMIT 1');
        $rStmt->execute(['id' => $regId]);
        $reg = $rStmt->fetch();

        if (!$isPaidRequired) {
            self::sendConfirmationEmail($event, $reg);
        }

        return ['already_registered' => false, 'registration' => $reg];
    }

    public static function confirmOrderPaid(string $orderId, string $paymentRef = ''): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM event_registrations WHERE cashfree_order_id = :oid LIMIT 1');
        $stmt->execute(['oid' => $orderId]);
        $reg = $stmt->fetch();
        if (!$reg) return null;

        if ($reg['payment_status'] !== 'paid') {
            $upd = $pdo->prepare("UPDATE event_registrations SET payment_status = 'paid', payment_ref = :pref WHERE id = :id");
            $upd->execute(['pref' => $paymentRef, 'id' => (int)$reg['id']]);
            $reg['payment_status'] = 'paid';
            $reg['payment_ref'] = $paymentRef;

            $eStmt = $pdo->prepare('SELECT * FROM events WHERE id = :eid LIMIT 1');
            $eStmt->execute(['eid' => (int)$reg['event_id']]);
            $event = $eStmt->fetch();
            if ($event) {
                self::sendConfirmationEmail($event, $reg);
            }
        }
        return $reg;
    }

    public static function markRegistrationPaidManual(int $regId): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM event_registrations WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $regId]);
        $reg = $stmt->fetch();
        if (!$reg) return;

        $pdo->prepare("UPDATE event_registrations SET payment_status = 'paid', payment_ref = 'MANUAL-ADMIN' WHERE id = :id")->execute(['id' => $regId]);
        $eStmt = $pdo->prepare('SELECT * FROM events WHERE id = :eid LIMIT 1');
        $eStmt->execute(['eid' => (int)$reg['event_id']]);
        $event = $eStmt->fetch();
        if ($event) {
            self::sendConfirmationEmail($event, $reg);
        }
    }

    public static function getRegistrationsAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT er.*, e.title_bn AS event_title_bn, e.slug AS event_slug
                FROM event_registrations er
                INNER JOIN events e ON er.event_id = e.id
                ORDER BY er.created_at DESC LIMIT 100';
        return $pdo->query($sql)->fetchAll();
    }

    private static function sendConfirmationEmail(array $event, array $reg): void
    {
        $pdo = Database::getInstance()->getConnection();
        $subject = 'Event Confirmed: ' . ($event['title_en'] ?: $event['title_bn']) . ' [' . $reg['registration_code'] . ']';
        $body = '<h2>Registration Confirmed!</h2>'
              . '<p>Dear <strong>' . htmlspecialchars($reg['attendee_name']) . '</strong>,</p>'
              . '<p>Your registration code is <strong>' . htmlspecialchars($reg['registration_code']) . '</strong> for <strong>' . htmlspecialchars($event['title_bn']) . '</strong>.</p>'
              . '<p><strong>When:</strong> ' . htmlspecialchars($event['start_datetime']) . '</p>';

        if ($event['event_mode'] === 'online' && !empty($event['meet_link'])) {
            $body .= '<p><strong>Join Online Link:</strong> <a href="' . htmlspecialchars($event['meet_link']) . '">' . htmlspecialchars($event['meet_link']) . '</a></p>';
        } elseif ($event['event_mode'] === 'offline') {
            $body .= '<p><strong>Venue:</strong> ' . htmlspecialchars($event['venue_address'] ?? '') . '</p>';
            if (!empty($event['google_maps_url'])) {
                $body .= '<p><strong>Google Maps:</strong> <a href="' . htmlspecialchars($event['google_maps_url']) . '">Open Directions</a></p>';
            }
        }

        if (MailService::send($reg['attendee_email'], $subject, $body)) {
            $pdo->prepare('UPDATE event_registrations SET email_sent = 1 WHERE id = :id')->execute(['id' => (int)$reg['id']]);
        }
    }
}
