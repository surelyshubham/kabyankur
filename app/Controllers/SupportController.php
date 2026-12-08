<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/SupportTicket.php';
require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Services/MailService.php';

/**
 * Support Desk Controller (Student & Admin Inbox)
 */
class SupportController extends Controller
{
    public function studentSubmit(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/profile'));
        }
        $student = Student::findByUserId(Auth::id());
        SupportTicket::createInquiry([
            'student_id' => (int)$student['id'],
            'category' => sanitize($_POST['category'] ?? 'other'),
            'subject' => sanitize($_POST['subject'] ?? 'Student Support'),
            'message' => sanitize($_POST['message'] ?? ''),
        ]);
        flash('success', Language::current() === 'en' ? 'Support ticket submitted!' : 'সহায়তা টিকিট পাঠানো হয়েছে!');
        $this->redirect(base_url('student/profile'));
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/support_inbox', [
            'pageTitle' => Language::current() === 'en' ? 'Support Inbox' : 'সাপোর্ট ইনবক্স',
            'tickets' => SupportTicket::getAllAdmin(),
        ], 'admin');
    }

    public function adminReply(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/support'));
        }
        $reply = sanitize($_POST['admin_reply'] ?? '');
        $status = sanitize($_POST['status'] ?? 'resolved');
        $email = SupportTicket::replyTicket((int)$_POST['ticket_id'], $status, $reply);

        if ($email) {
            MailService::send($email, 'Kabyankur Support Reply', '<p>' . nl2br(e($reply)) . '</p>');
        }
        flash('success', 'Reply saved & notification sent.');
        $this->redirect(base_url('admin/support'));
    }
}
