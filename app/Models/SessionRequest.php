<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/ClassSession.php';

/**
 * 1-on-1 Personal Class Absence & Slot Reschedule Requests Model
 */
class SessionRequest
{
    public static function create(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO session_requests (student_id, session_id, request_type, requested_date, requested_time, reason, status)
             VALUES (:sid, :sessid, :rtype, :rdate, :rtime, :reason, :status)'
        );
        $stmt->execute([
            'sid' => (int)$data['student_id'],
            'sessid' => (int)$data['session_id'],
            'rtype' => $data['request_type'] ?? 'reschedule',
            'rdate' => !empty($data['requested_date']) ? $data['requested_date'] : null,
            'rtime' => !empty($data['requested_time']) ? $data['requested_time'] : null,
            'reason' => $data['reason'] ?? '',
            'status' => 'pending',
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function getPendingForAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT sr.*, s.student_id AS student_code, s.name_bn, s.name_en, s.email, cs.session_date, cs.start_time
                FROM session_requests sr
                INNER JOIN students s ON sr.student_id = s.id
                INNER JOIN class_sessions cs ON sr.session_id = cs.id
                WHERE sr.status = "pending"
                ORDER BY sr.created_at DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function getForStudent(int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT sr.*, cs.session_date, cs.start_time
             FROM session_requests sr
             INNER JOIN class_sessions cs ON sr.session_id = cs.id
             WHERE sr.student_id = :sid
             ORDER BY sr.created_at DESC'
        );
        $stmt->execute(['sid' => $studentPk]);
        return $stmt->fetchAll();
    }

    public static function decide(int $requestId, string $decision, string $adminNote = ''): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT sr.*, s.email FROM session_requests sr INNER JOIN students s ON sr.student_id = s.id WHERE sr.id = :id LIMIT 1');
        $stmt->execute(['id' => $requestId]);
        $req = $stmt->fetch();
        if (!$req) return;

        $upd = $pdo->prepare('UPDATE session_requests SET status = :st, admin_note = :note WHERE id = :id');
        $upd->execute(['st' => $decision, 'note' => $adminNote, 'id' => $requestId]);

        if ($decision === 'approved') {
            if ($req['request_type'] === 'absence') {
                ClassSession::markCancelled((int)$req['session_id'], 'Student absence approved: ' . $req['reason']);
            } elseif (!empty($req['requested_date']) && !empty($req['requested_time'])) {
                require_once APP_PATH . '/Models/CmsContent.php';
                $dur = max(15, (int)CmsContent::getSetting('personal_slot_duration_minutes', '30'));
                $end = date('H:i:s', strtotime($req['requested_time'] . ' +' . $dur . ' minutes'));
                ClassSession::reschedule((int)$req['session_id'], $req['requested_date'], $req['requested_time'], $end, '1-on-1 reschedule approved');
            }
        }

        MailService::send(
            $req['email'],
            'Kabyankur Class Request ' . ucfirst($decision),
            '<p>Your 1-on-1 class request has been <strong>' . e($decision) . '</strong>.</p><p>' . e($adminNote) . '</p>'
        );
    }
}
