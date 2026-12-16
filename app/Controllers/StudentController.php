<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Models/Announcement.php';
require_once APP_PATH . '/Models/ClassSession.php';
require_once APP_PATH . '/Models/TongueTwister.php';
require_once APP_PATH . '/Models/Attendance.php';
require_once APP_PATH . '/Helpers/FeeGate.php';

/**
 * Student Portal Controller
 */
class StudentController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $feeInfo = FeeGate::getCurrentMonthStatus((int)$student['id']);
        $sessions = ClassSession::getUpcomingForStudent((int)$student['id'], $student['batch_id'] ? (int)$student['batch_id'] : null);
        $announcements = Announcement::getForStudent(
            $student['course_id'] ? (int)$student['course_id'] : null,
            $student['batch_id'] ? (int)$student['batch_id'] : null,
            (int)$student['id'],
            (string)($student['class_type'] ?? 'group')
        );

        $pdo = Database::getInstance()->getConnection();
        $openExams = $pdo->query('SELECT * FROM exams WHERE is_active = 1 AND registration_deadline >= CURDATE() ORDER BY start_date ASC')->fetchAll();
        $ttPoints = TongueTwister::getStudentMonthlyPoints((int)$student['id']);
        $attData = Attendance::getForStudent((int)$student['id'], 10);

        $this->view('student/dashboard', [
            'pageTitle' => Language::current() === 'en' ? 'Student Dashboard' : 'শিক্ষার্থী ড্যাশবোর্ড',
            'student' => $student,
            'feeInfo' => $feeInfo,
            'sessions' => $sessions,
            'announcements' => array_slice($announcements, 0, 3),
            'openExams' => $openExams,
            'ttPoints' => $ttPoints,
            'attSummary' => $attData['summary'],
        ], 'student');
    }

    public function announcements(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $feeInfo = FeeGate::getCurrentMonthStatus((int)$student['id']);
        $announcements = Announcement::getForStudent(
            $student['course_id'] ? (int)$student['course_id'] : null,
            $student['batch_id'] ? (int)$student['batch_id'] : null,
            (int)$student['id'],
            (string)($student['class_type'] ?? 'group')
        );

        $batchMeetLink = null;
        if (!empty($student['batch_id'])) {
            $pdo = Database::getInstance()->getConnection();
            $stmt = $pdo->prepare('SELECT meet_link FROM batches WHERE id = :bid LIMIT 1');
            $stmt->execute(['bid' => (int)$student['batch_id']]);
            $batchMeetLink = $stmt->fetchColumn() ?: null;
        }

        $this->view('student/announcements', [
            'pageTitle' => Language::current() === 'en' ? 'Announcements & Class Links' : 'নোটিশ ও ক্লাস লিংক',
            'student' => $student,
            'feeInfo' => $feeInfo,
            'announcements' => $announcements,
            'batchMeetLink' => $feeInfo['meet_allowed'] ? $batchMeetLink : null,
        ], 'student');
    }

    public function profile(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM support_tickets WHERE student_id = ? ORDER BY created_at DESC');
        $stmt->execute([(int)$student['id']]);
        $tickets = $stmt->fetchAll();

        $this->view('student/profile', [
            'pageTitle' => Language::current() === 'en' ? 'My Master Profile & Support' : 'আমার প্রোফাইল ও সহায়তা',
            'student' => $student,
            'tickets' => $tickets,
        ], 'student');
    }

    public function updateProfile(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/profile'));
        }

        $student = Student::findByUserId(Auth::id());
        $pdo = Database::getInstance()->getConnection();

        // Direct contact/address updates allowed immediately
        $stmt = $pdo->prepare('UPDATE students SET phone_whatsapp = :wa, address = :addr, hometown_city = :city WHERE id = :id');
        $stmt->execute([
            'wa' => sanitize($_POST['phone_whatsapp'] ?? $student['phone_whatsapp']),
            'addr' => sanitize($_POST['address'] ?? $student['address']),
            'city' => sanitize($_POST['hometown_city'] ?? $student['hometown_city']),
            'id' => (int)$student['id'],
        ]);

        // Certificate-critical fields (legal name, guardian name) require admin approval
        $reqNameBn = sanitize($_POST['req_name_bn'] ?? '');
        $reqNameEn = sanitize($_POST['req_name_en'] ?? '');
        $reqGuardian = sanitize($_POST['req_guardian_name'] ?? '');
        if ($reqNameBn !== '' || $reqNameEn !== '' || $reqGuardian !== '') {
            $pending = json_encode([
                'name_bn' => $reqNameBn ?: $student['name_bn'],
                'name_en' => $reqNameEn ?: $student['name_en'],
                'guardian_name' => $reqGuardian ?: $student['guardian_name_en'],
            ], JSON_UNESCAPED_UNICODE);
            $pStmt = $pdo->prepare('UPDATE students SET pending_profile_json = :pj WHERE id = :id');
            $pStmt->execute(['pj' => $pending, 'id' => (int)$student['id']]);
        }

        flash('success', Language::current() === 'en' ? 'Profile updated successfully.' : 'প্রোফাইল সফলভাবে হালনাগাদ হয়েছে।');
        $this->redirect(base_url('student/profile'));
    }
}
