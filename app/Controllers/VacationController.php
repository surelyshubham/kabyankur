<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Vacation.php';
require_once APP_PATH . '/Models/Student.php';

/**
 * Vacation & Annual Holiday Controller
 */
class VacationController extends Controller
{
    public function studentIndex(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $this->view('student/vacations', [
            'pageTitle' => Language::current() === 'en' ? 'Holiday Calendar' : 'ছুটির তালিকা',
            'student' => $student,
            'vacations' => Vacation::getAll(),
        ], 'student');
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/vacations', [
            'pageTitle' => Language::current() === 'en' ? 'Vacation List Manager' : 'ছুটির ক্যালেন্ডার ব্যবস্থাপনা',
            'vacations' => Vacation::getAll(),
        ], 'admin');
    }

    public function adminStore(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/vacations'));
        }

        Vacation::create([
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'start_date' => sanitize($_POST['start_date'] ?? ''),
            'end_date' => sanitize($_POST['end_date'] ?? ''),
            'description_bn' => sanitize($_POST['description_bn'] ?? ''),
            'description_en' => sanitize($_POST['description_en'] ?? ''),
        ]);

        flash('success', Language::current() === 'en' ? 'Holiday added & schedule updated.' : 'ছুটি যুক্ত হয়েছে এবং ক্লাস শিডিউল হালনাগাদ করা হয়েছে।');
        $this->redirect(base_url('admin/vacations'));
    }

    public function adminDelete(string $id): void
    {
        Auth::requireRole('admin');
        Vacation::delete((int)$id);
        flash('success', Language::current() === 'en' ? 'Holiday removed.' : 'ছুটি মুছে ফেলা হয়েছে।');
        $this->redirect(base_url('admin/vacations'));
    }
}
