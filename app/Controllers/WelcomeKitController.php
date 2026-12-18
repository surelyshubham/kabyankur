<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/WelcomeKit.php';
require_once APP_PATH . '/Models/Student.php';

/**
 * Welcome Kit Controller
 */
class WelcomeKitController extends Controller
{
    public function studentIndex(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $this->view('student/welcome_kit', [
            'pageTitle' => Language::current() === 'en' ? 'Complimentary Welcome Kit' : 'ওয়েলকাম কিট',
            'student' => $student,
            'kit' => WelcomeKit::getForStudent((int)$student['id']),
        ], 'student');
    }

    public function studentUpdateSizes(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/welcome-kit'));
        }
        $student = Student::findByUserId(Auth::id());
        WelcomeKit::updateSizes((int)$student['id'], sanitize($_POST['tshirt_size'] ?? 'M'), sanitize($_POST['uttoriyo_size'] ?? 'Standard'));
        flash('success', Language::current() === 'en' ? 'Sizes updated.' : 'সাইজ হালনাগাদ হয়েছে।');
        $this->redirect(base_url('student/welcome-kit'));
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/welcome_kits', [
            'pageTitle' => Language::current() === 'en' ? 'Welcome Kit & Merchandise Tracker' : 'ওয়েলকাম কিট ট্র্যাকার',
            'kits' => WelcomeKit::getAllAdmin(),
            'summary' => WelcomeKit::getSizeSummary(),
        ], 'admin');
    }

    public static function adminUpdate(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            header('Location: ' . base_url('admin/welcome-kits'));
            exit;
        }
        WelcomeKit::updateFulfillment(
            (int)$_POST['kit_id'],
            sanitize($_POST['status'] ?? 'pending'),
            sanitize($_POST['courier_name'] ?? ''),
            sanitize($_POST['tracking_number'] ?? ''),
            sanitize($_POST['notes'] ?? ''),
            sanitize($_POST['tracking_url'] ?? '')
        );
        flash('success', 'Welcome kit status updated.');
        header('Location: ' . base_url('admin/welcome-kits'));
        exit;
    }
}
