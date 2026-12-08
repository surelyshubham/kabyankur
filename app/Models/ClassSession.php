<?php
declare(strict_types=1);

require_once APP_PATH . '/Services/GoogleCalendarService.php';
require_once APP_PATH . '/Services/MailService.php';
require_once APP_PATH . '/Models/CmsContent.php';

/**
 * Class Sessions, Cancellations & Reschedules Model
 */
class ClassSession
{
    public static function getUpcomingForAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT cs.*, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en, s.name_bn AS student_name_bn, s.name_en AS student_name_en
                FROM class_sessions cs
                LEFT JOIN batches b ON cs.batch_id = b.id
                LEFT JOIN students s ON cs.student_id = s.id
                WHERE cs.session_date >= CURDATE()
                ORDER BY cs.session_date ASC, cs.start_time ASC
                LIMIT 50';
        return $pdo->query($sql)->fetchAll();
    }

    public static function getUpcomingForStudent(int $studentPk, ?int $batchId): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT cs.*, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en
             FROM class_sessions cs
             LEFT JOIN batches b ON cs.batch_id = b.id
             WHERE (cs.student_id = :sid OR (:bid > 0 AND cs.batch_id = :bid2))
             AND cs.session_date >= CURDATE()
             ORDER BY cs.session_date ASC, cs.start_time ASC
             LIMIT 20'
        );
        $stmt->execute(['sid' => $studentPk, 'bid' => $batchId ?? 0, 'bid2' => $batchId ?? 0]);
        return $stmt->fetchAll();
    }

    public static function createSession(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $eventId = null;
        $tutorToken = CmsContent::getSetting('tutor_google_refresh_token');

        if (!empty($tutorToken)) {
            $cal = new GoogleCalendarService();
            $eventId = $cal->createEvent($tutorToken, [
                'summary' => $data['summary'] ?? 'Kabyankur Recitation Class',
                'start_iso' => $data['session_date'] . 'T' . $data['start_time'] . '+05:30',
                'end_iso' => $data['session_date'] . 'T' . $data['end_time'] . '+05:30',
            ]);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO class_sessions (batch_id, student_id, session_date, start_time, end_time, status, google_event_id)
             VALUES (:bid, :sid, :sdate, :stime, :etime, :status, :geid)'
        );
        $stmt->execute([
            'bid' => !empty($data['batch_id']) ? (int)$data['batch_id'] : null,
            'sid' => !empty($data['student_id']) ? (int)$data['student_id'] : null,
            'sdate' => $data['session_date'],
            'stime' => $data['start_time'],
            'etime' => $data['end_time'],
            'status' => 'scheduled',
            'geid' => $eventId,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function markCancelled(int $sessionId, string $reason): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM class_sessions WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $sessionId]);
        $session = $stmt->fetch();
        if (!$session) return;

        $upd = $pdo->prepare("UPDATE class_sessions SET status = 'cancelled', reason_bn = :rbn, reason_en = :ren WHERE id = :id");
        $upd->execute(['rbn' => $reason, 'ren' => $reason, 'id' => $sessionId]);

        $tutorToken = CmsContent::getSetting('tutor_google_refresh_token');
        if (!empty($tutorToken) && !empty($session['google_event_id'])) {
            (new GoogleCalendarService())->updateEvent($tutorToken, $session['google_event_id'], [
                'summary' => '[CANCELLED] Kabyankur Class',
                'description' => $reason,
            ]);
        }

        // Post highlighted announcement banner
        $ann = $pdo->prepare(
            'INSERT INTO announcements (target_type, target_id, title_bn, title_en, content_bn, content_en, is_highlighted)
             VALUES (:tt, :tid, :tbn, :ten, :cbn, :cen, 1)'
        );
        $ann->execute([
            'tt' => !empty($session['batch_id']) ? 'batch' : 'all',
            'tid' => $session['batch_id'] ?: null,
            'tbn' => 'ক্লাস বাতিল বিজ্ঞপ্তি (' . $session['session_date'] . ')',
            'ten' => 'Class Cancelled Notice (' . $session['session_date'] . ')',
            'cbn' => 'কারণ: ' . $reason,
            'cen' => 'Reason: ' . $reason,
        ]);
    }

    public static function reschedule(int $sessionId, string $newDate, string $newStartTime, string $newEndTime, string $reason): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM class_sessions WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $sessionId]);
        $session = $stmt->fetch();
        if (!$session) return;

        $upd = $pdo->prepare(
            "UPDATE class_sessions
             SET original_date = COALESCE(original_date, session_date),
                 session_date = :ndate, start_time = :stime, end_time = :etime,
                 status = 'rescheduled', reason_bn = :rbn, reason_en = :ren
             WHERE id = :id"
        );
        $upd->execute([
            'ndate' => $newDate, 'stime' => $newStartTime, 'etime' => $newEndTime,
            'rbn' => $reason, 'ren' => $reason, 'id' => $sessionId,
        ]);

        $tutorToken = CmsContent::getSetting('tutor_google_refresh_token');
        if (!empty($tutorToken) && !empty($session['google_event_id'])) {
            (new GoogleCalendarService())->updateEvent($tutorToken, $session['google_event_id'], [
                'summary' => '[RESCHEDULED] Kabyankur Class',
                'start_iso' => $newDate . 'T' . $newStartTime . '+05:30',
                'end_iso' => $newDate . 'T' . $newEndTime . '+05:30',
                'description' => $reason,
            ]);
        }

        $ann = $pdo->prepare(
            'INSERT INTO announcements (target_type, target_id, title_bn, title_en, content_bn, content_en, is_highlighted)
             VALUES (:tt, :tid, :tbn, :ten, :cbn, :cen, 1)'
        );
        $ann->execute([
            'tt' => !empty($session['batch_id']) ? 'batch' : 'all',
            'tid' => $session['batch_id'] ?: null,
            'tbn' => 'ক্লাস সময় পরিবর্তন: ' . $newDate . ' (' . substr($newStartTime, 0, 5) . ')',
            'ten' => 'Class Rescheduled to ' . $newDate . ' at ' . substr($newStartTime, 0, 5),
            'cbn' => $reason,
            'cen' => $reason,
        ]);
    }
}
