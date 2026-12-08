<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/ClassSession.php';
require_once APP_PATH . '/Models/SessionRequest.php';
require_once APP_PATH . '/Models/Batch.php';
require_once APP_PATH . '/Models/Student.php';

/**
 * Class Reschedule, Cancellation & 1-on-1 Absence Controller
 */
class ClassScheduleController extends Controller
{
    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/schedule/index', [
            'pageTitle' => Language::current() === 'en' ? 'Class Reschedules & Offs' : 'ক্লাস রিশিডিউল ও ছুটি ব্যবস্থাপনা',
            'sessions' => ClassSession::getUpcomingForAdmin(),
            'requests' => SessionRequest::getPendingForAdmin(),
            'batches' => Batch::getAllBatches(),
        ], 'admin');
    }

    public function adminCreateSession(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/schedule'));
        }

        ClassSession::createSession([
            'batch_id' => $_POST['batch_id'] ?? null,
            'session_date' => sanitize($_POST['session_date'] ?? date('Y-m-d')),
            'start_time' => sanitize($_POST['start_time'] ?? '18:00:00'),
            'end_time' => sanitize($_POST['end_time'] ?? '19:00:00'),
            'summary' => sanitize($_POST['summary'] ?? 'Kabyankur Class Session'),
        ]);

        flash('success', Language::current() === 'en' ? 'Class session scheduled & synced.' : 'ক্লাস সেশন সংযুক্ত হয়েছে।');
        $this->redirect(base_url('admin/schedule'));
    }

    public function adminCancelSession(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/schedule'));
        }

        ClassSession::markCancelled((int)$_POST['session_id'], sanitize($_POST['reason'] ?? 'Tutor unavailable'));
        flash('success', Language::current() === 'en' ? 'Session marked off & students notified.' : 'ক্লাস বাতিল করা হয়েছে এবং নোটিশ প্রকাশিত হয়েছে।');
        $this->redirect(base_url('admin/schedule'));
    }

    public function adminRescheduleSession(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/schedule'));
        }

        $start = sanitize($_POST['new_time'] ?? '18:00:00');
        $end = date('H:i:s', strtotime($start . ' +60 minutes'));
        ClassSession::reschedule((int)$_POST['session_id'], sanitize($_POST['new_date']), $start, $end, sanitize($_POST['reason'] ?? 'Rescheduled by tutor'));
        flash('success', Language::current() === 'en' ? 'Session rescheduled & Google Calendar updated.' : 'ক্লাস রিশিডিউল সম্পন্ন হয়েছে।');
        $this->redirect(base_url('admin/schedule'));
    }

    public function adminDecideRequest(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/schedule'));
        }

        SessionRequest::decide(
            (int)$_POST['request_id'],
            sanitize($_POST['decision'] ?? 'rejected'),
            sanitize($_POST['admin_note'] ?? '')
        );
        flash('success', Language::current() === 'en' ? 'Request processed.' : 'আবেদনটি প্রক্রিয়াকরণ হয়েছে।');
        $this->redirect(base_url('admin/schedule'));
    }

    public function studentRequestForm(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $this->view('student/reschedule_request', [
            'pageTitle' => Language::current() === 'en' ? 'Absence & Reschedule Request' : 'অনুপস্থিতি ও স্লট পরিবর্তন',
            'student' => $student,
            'sessions' => ClassSession::getUpcomingForStudent((int)$student['id'], $student['batch_id'] ? (int)$student['batch_id'] : null),
            'requests' => SessionRequest::getForStudent((int)$student['id']),
        ], 'student');
    }

    public function studentSubmitRequest(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/reschedule'));
        }

        $student = Student::findByUserId(Auth::id());
        SessionRequest::create([
            'student_id' => (int)$student['id'],
            'session_id' => (int)$_POST['session_id'],
            'request_type' => sanitize($_POST['request_type'] ?? 'reschedule'),
            'requested_date' => sanitize($_POST['requested_date'] ?? ''),
            'requested_time' => sanitize($_POST['requested_time'] ?? ''),
            'reason' => sanitize($_POST['reason'] ?? ''),
        ]);

        flash('success', Language::current() === 'en' ? 'Your request has been sent to the tutor.' : 'আপনার আবেদন শিক্ষিকার কাছে পাঠানো হয়েছে।');
        $this->redirect(base_url('student/reschedule'));
    }
}
