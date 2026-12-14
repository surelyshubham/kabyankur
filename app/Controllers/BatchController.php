<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Batch.php';
require_once APP_PATH . '/Models/CmsContent.php';
require_once APP_PATH . '/Models/Attendance.php';

/**
 * Admin Batch & Availability Management Controller
 */
class BatchController extends Controller
{
    public function index(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $unassigned = $pdo->query('SELECT id, student_id, name_bn, name_en, class_type FROM students WHERE batch_id IS NULL ORDER BY id DESC')->fetchAll();

        $this->view('admin/batches/index', [
            'pageTitle' => Language::current() === 'en' ? 'Batches & Calendar' : 'ব্যাচ ও সময়সূচি ব্যবস্থাপনা',
            'batches' => Batch::getAllBatches(),
            'courses' => Batch::getActiveCourses(),
            'slots' => Batch::getAllSlotsAdmin(),
            'unassigned' => $unassigned,
            'googleConnected' => CmsContent::getSetting('tutor_google_connected', '0') === '1',
            'personalDuration' => CmsContent::getSetting('personal_slot_duration_minutes', '30'),
            'registrationFee' => CmsContent::getSetting('registration_fee', '500'),
        ], 'admin');
    }

    public function createForm(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/batches/create', [
            'pageTitle' => Language::current() === 'en' ? 'Create Batch / Slot' : 'নতুন ব্যাচ তৈরি করুন',
            'courses' => Batch::getActiveCourses(),
        ], 'admin');
    }

    public function store(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/batches'));
        }

        Batch::createBatch([
            'course_id' => $_POST['course_id'],
            'name_bn' => sanitize($_POST['name_bn'] ?? ''),
            'name_en' => sanitize($_POST['name_en'] ?? ''),
            'batch_type' => sanitize($_POST['batch_type'] ?? 'group'),
            'day_of_week' => sanitize($_POST['day_of_week'] ?? ''),
            'start_time' => sanitize($_POST['start_time'] ?? '18:00:00'),
            'end_time' => sanitize($_POST['end_time'] ?? '19:00:00'),
            'max_students' => (int)($_POST['max_students'] ?? 8),
            'meet_link' => sanitize($_POST['meet_link'] ?? ''),
            'publish_slot' => isset($_POST['publish_slot']),
        ]);

        flash('success', Language::current() === 'en' ? 'Batch created successfully.' : 'নতুন ব্যাচ সফলভাবে তৈরি হয়েছে।');
        $this->redirect(base_url('admin/batches'));
    }

    public function assignStudent(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/batches'));
        }

        $studentPk = (int)($_POST['student_id'] ?? 0);
        $batchId = (int)($_POST['batch_id'] ?? 0);
        if ($studentPk > 0 && $batchId > 0) {
            Batch::assignStudent($studentPk, $batchId);
            flash('success', Language::current() === 'en' ? 'Student assigned to batch.' : 'শিক্ষার্থীকে ব্যাচে যুক্ত করা হয়েছে।');
        }
        $this->redirect(base_url('admin/batches'));
    }

    public function saveSettings(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/batches'));
        }
        $dur = max(15, min(120, (int)($_POST['personal_slot_duration_minutes'] ?? 30)));
        $regFee = max(0, (float)($_POST['registration_fee'] ?? 500));
        CmsContent::saveSetting('personal_slot_duration_minutes', (string)$dur);
        CmsContent::saveSetting('registration_fee', (string)$regFee);
        flash('success', Language::current() === 'en' ? 'Slot & registration settings saved.' : 'স্লট ও রেজিস্ট্রেশন সেটিংস সংরক্ষিত হয়েছে।');
        $this->redirect(base_url('admin/batches'));
    }

    public function show(string $id): void
    {
        Auth::requireRole('admin');
        $batchId = (int)$id;
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT b.*, c.title_bn AS course_title_bn, c.title_en AS course_title_en
             FROM batches b
             INNER JOIN courses c ON b.course_id = c.id
             WHERE b.id = ? LIMIT 1'
        );
        $stmt->execute([$batchId]);
        $batch = $stmt->fetch();
        if (!$batch) {
            flash('error', 'Batch not found.');
            $this->redirect(base_url('admin/batches'));
        }

        $date = sanitize($_GET['date'] ?? date('Y-m-d')) ?: date('Y-m-d');
        $roster = Attendance::getForBatchDate($batchId, $date);

        $this->view('admin/batches/show', [
            'pageTitle' => Language::field($batch, 'name') . ' — ' . (Language::current() === 'en' ? 'Roster & Attendance' : 'শিক্ষার্থী ও উপস্থিতি'),
            'batch' => $batch,
            'roster' => $roster,
            'attDate' => $date,
        ], 'admin');
    }

    public function saveAttendance(string $id): void
    {
        Auth::requireRole('admin');
        $batchId = (int)$id;
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/batches/' . $batchId));
        }
        $date = sanitize($_POST['attendance_date'] ?? date('Y-m-d')) ?: date('Y-m-d');
        $statuses = $_POST['status'] ?? [];
        $remarks = $_POST['remarks'] ?? [];
        if (!empty($statuses)) {
            Attendance::markBatch($batchId, $date, $statuses, (int)Auth::id(), $remarks);
            flash('success', Language::current() === 'en' ? 'Live class attendance saved for ' . $date . '.' : $date . ' তারিখের উপস্থিতি সংরক্ষিত হয়েছে।');
        }
        $this->redirect(base_url('admin/batches/' . $batchId . '?date=' . urlencode($date)));
    }

    public function updateCourseMedia(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/batches'));
        }
        $courseId = (int)($_POST['course_id'] ?? 0);
        if ($courseId > 0) {
            Batch::updateCourseMediaAndVisibility(
                $courseId,
                sanitize($_POST['thumbnail_url'] ?? ''),
                $_FILES['thumbnail_file'] ?? null,
                !empty($_POST['show_on_home'])
            );
            flash('success', Language::current() === 'en' ? 'Department image & homepage visibility updated.' : 'বিভাগের ছবি ও হোমপেজ প্রদর্শন আপডেট হয়েছে।');
        }
        $this->redirect(base_url('admin/batches'));
    }

    public function toggleSlotHome(string $id): void
    {
        Auth::requireRole('admin');
        Batch::toggleSlotHome((int)$id);
        flash('success', Language::current() === 'en' ? 'Slot homepage visibility updated.' : 'স্লটের হোমপেজ প্রদর্শন আপডেট হয়েছে।');
        $this->redirect(base_url('admin/batches'));
    }
}
