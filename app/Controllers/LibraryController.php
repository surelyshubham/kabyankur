<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/LibraryItem.php';
require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Models/Batch.php';

/**
 * Digital Library Controller (Student & Admin)
 */
class LibraryController extends Controller
{
    public function studentIndex(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $items = LibraryItem::getForStudent(
            $student['course_id'] ? (int)$student['course_id'] : null,
            $student['batch_id'] ? (int)$student['batch_id'] : null
        );

        $this->view('student/library', [
            'pageTitle' => Language::current() === 'en' ? 'Digital Library' : 'ডিজিটাল লাইব্রেরি',
            'student' => $student,
            'items' => $items,
        ], 'student');
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/library/index', [
            'pageTitle' => Language::current() === 'en' ? 'Digital Library Manager' : 'ডিজিটাল লাইব্রেরি ব্যবস্থাপনা',
            'items' => LibraryItem::getAllAdmin(),
            'courses' => Batch::getActiveCourses(),
            'batches' => Batch::getAllBatches(),
        ], 'admin');
    }

    public function adminStore(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/library'));
        }

        LibraryItem::create([
            'course_id' => $_POST['course_id'] ?? null,
            'batch_id' => $_POST['batch_id'] ?? null,
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'media_type' => sanitize($_POST['media_type'] ?? 'youtube'),
            'media_url' => trim((string)($_POST['media_url'] ?? '')),
            'lyrics_bn' => trim((string)($_POST['lyrics_bn'] ?? '')),
            'lyrics_en' => trim((string)($_POST['lyrics_en'] ?? '')),
            'is_published' => isset($_POST['is_published']),
        ]);

        flash('success', Language::current() === 'en' ? 'Library material added.' : 'লাইব্রেরি উপকরণ যুক্ত হয়েছে।');
        $this->redirect(base_url('admin/library'));
    }

    public function adminToggle(string $id): void
    {
        Auth::requireRole('admin');
        LibraryItem::togglePublish((int)$id);
        $this->redirect(base_url('admin/library'));
    }
}
