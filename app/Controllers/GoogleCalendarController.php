<?php
declare(strict_types=1);

require_once APP_PATH . '/Services/GoogleCalendarService.php';
require_once APP_PATH . '/Models/Student.php';

/**
 * Google Calendar OAuth & Student .ics WebCal Feed Controller
 */
class GoogleCalendarController extends Controller
{
    public function connectTutor(): void
    {
        Auth::requireRole('admin');
        $service = new GoogleCalendarService();
        $this->redirect($service->getAuthUrl('tutor'));
    }

    public function connectStudent(): void
    {
        Auth::requireRole('student');
        $service = new GoogleCalendarService();
        $this->redirect($service->getAuthUrl('student'));
    }

    public function callback(): void
    {
        $code = $_GET['code'] ?? '';
        $state = $_GET['state'] ?? 'tutor';
        if (empty($code)) {
            flash('error', 'Google authorization cancelled or missing code.');
            $this->redirect($state === 'admin' || $state === 'tutor' ? base_url('admin/batches') : base_url('student/dashboard'));
        }

        $service = new GoogleCalendarService();
        $tokens = $service->exchangeCode($code);

        if (!$tokens || empty($tokens['refresh_token'])) {
            flash('error', 'Could not obtain Google Calendar refresh token. Check OAuth credentials in config.');
            $this->redirect($state === 'tutor' ? base_url('admin/batches') : base_url('student/dashboard'));
        }

        $pdo = Database::getInstance()->getConnection();

        if ($state === 'tutor' && Auth::role() === 'admin') {
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('tutor_google_refresh_token', :val) ON DUPLICATE KEY UPDATE setting_value = :val2");
            $stmt->execute(['val' => $tokens['refresh_token'], 'val2' => $tokens['refresh_token']]);

            $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('tutor_google_connected', '1') ON DUPLICATE KEY UPDATE setting_value = '1'");
            flash('success', 'Tutor Google Calendar connected successfully.');
            $this->redirect(base_url('admin/batches'));
        }

        if ($state === 'student' && Auth::role() === 'student') {
            $stmt = $pdo->prepare('UPDATE students SET google_refresh_token = :rt WHERE user_id = :uid');
            $stmt->execute(['rt' => $tokens['refresh_token'], 'uid' => Auth::id()]);
            flash('success', 'Your Google Calendar is now synced with Kabyankur classes.');
            $this->redirect(base_url('student/dashboard'));
        }

        $this->redirect(base_url());
    }

    /**
     * Publicly subscribable .ics calendar feed per student (no Google OAuth required)
     */
    public function icsFeed(string $token): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id, student_id, batch_id, name_en FROM students WHERE ics_feed_token = :tok LIMIT 1');
        $stmt->execute(['tok' => $token]);
        $student = $stmt->fetch();

        if (!$student) {
            http_response_code(404);
            exit('Invalid calendar feed token');
        }

        $sql = 'SELECT cs.*, b.name_en AS batch_name
                FROM class_sessions cs
                LEFT JOIN batches b ON cs.batch_id = b.id
                WHERE (cs.student_id = :sid OR cs.batch_id = :bid)
                AND cs.status != "cancelled"
                ORDER BY cs.session_date ASC';
        $sStmt = $pdo->prepare($sql);
        $sStmt->execute(['sid' => $student['id'], 'bid' => $student['batch_id'] ?? 0]);
        $sessions = $sStmt->fetchAll();

        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: inline; filename="kabyankur-' . $student['student_id'] . '.ics"');

        echo "BEGIN:VCALENDAR\r\n";
        echo "VERSION:2.0\r\n";
        echo "PRODID:-//Kabyankur Recitation Academy//Schedule//EN\r\n";
        echo "X-WR-CALNAME:Kabyankur Classes ({$student['student_id']})\r\n";
        foreach ($sessions as $s) {
            $dtStart = date('Ymd\THis', strtotime($s['session_date'] . ' ' . $s['start_time']));
            $dtEnd = date('Ymd\THis', strtotime($s['session_date'] . ' ' . $s['end_time']));
            $summary = 'Kabyankur Class' . (!empty($s['batch_name']) ? ' - ' . $s['batch_name'] : '');
            echo "BEGIN:VEVENT\r\n";
            echo "UID:kabyankur-session-{$s['id']}@kabyankur.com\r\n";
            echo "DTSTART;TZID=Asia/Kolkata:{$dtStart}\r\n";
            echo "DTEND;TZID=Asia/Kolkata:{$dtEnd}\r\n";
            echo "SUMMARY:{$summary}\r\n";
            echo "STATUS:CONFIRMED\r\n";
            echo "END:VEVENT\r\n";
        }
        echo "END:VCALENDAR\r\n";
        exit;
    }
}
