<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Announcement.php';
require_once APP_PATH . '/Models/Batch.php';
require_once APP_PATH . '/Models/CmsContent.php';
require_once APP_PATH . '/Models/Attendance.php';
require_once APP_PATH . '/Models/Certificate.php';

/**
 * Admin Control Panel Controller
 */
class AdminController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $m = (int)date('n');
        $y = (int)date('Y');

        $activeStudentsCount = (int)$pdo->query("SELECT COUNT(*) FROM students s INNER JOIN users u ON s.user_id = u.id WHERE u.status = 'active'")->fetchColumn();
        $inactiveStudentsCount = (int)$pdo->query("SELECT COUNT(*) FROM students s INNER JOIN users u ON s.user_id = u.id WHERE u.status != 'active'")->fetchColumn();
        $paidThisMonth = (int)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM fee_invoices WHERE billing_month={$m} AND billing_year={$y} AND status='paid'")->fetchColumn();
        $pendingReqs = (int)$pdo->query("SELECT COUNT(*) FROM session_requests WHERE status='pending'")->fetchColumn();
        $openTickets = (int)$pdo->query("SELECT COUNT(*) FROM support_tickets WHERE status='open'")->fetchColumn();
        $todayClasses = $pdo->query("SELECT cs.*, b.name_bn FROM class_sessions cs LEFT JOIN batches b ON cs.batch_id=b.id WHERE cs.session_date = CURDATE() ORDER BY cs.start_time ASC")->fetchAll();

        // Active, Inactive, and Unpaid Students lists
        $allStudentsSql = "SELECT s.id, s.student_id, s.name_bn, s.name_en, s.phone_whatsapp, s.dob, u.status AS user_status,
                                  b.name_bn AS batch_name_bn, COALESCE(c.monthly_fee, 800) AS monthly_fee,
                                  fi.status AS fee_status
                           FROM students s
                           INNER JOIN users u ON s.user_id = u.id
                           LEFT JOIN batches b ON s.batch_id = b.id
                           LEFT JOIN courses c ON s.course_id = c.id
                           LEFT JOIN fee_invoices fi ON fi.student_id = s.id AND fi.billing_month = {$m} AND fi.billing_year = {$y}
                           ORDER BY s.id DESC";
        $allStudents = $pdo->query($allStudentsSql)->fetchAll();

        $activeList = [];
        $inactiveList = [];
        $unpaidList = [];
        $upcomingBirthdays = [];

        $today = new DateTimeImmutable('today');

        foreach ($allStudents as $stu) {
            if ($stu['user_status'] === 'active') {
                $activeList[] = $stu;
                if (($stu['fee_status'] ?? 'unpaid') !== 'paid') {
                    $unpaidList[] = $stu;
                }
            } else {
                $inactiveList[] = $stu;
            }

            if (!empty($stu['dob'])) {
                $dob = new DateTimeImmutable($stu['dob']);
                $nextBday = DateTimeImmutable::createFromFormat('Y-m-d', $today->format('Y') . '-' . $dob->format('m-d'));
                if ($nextBday < $today) {
                    $nextBday = $nextBday->modify('+1 year');
                }
                $daysUntil = (int)$today->diff($nextBday)->days;
                if ($daysUntil <= 7) {
                    $stu['days_until_bday'] = $daysUntil;
                    $stu['bday_date'] = $nextBday->format('Y-m-d');
                    $upcomingBirthdays[] = $stu;
                }
            }
        }

        usort($upcomingBirthdays, fn($a, $b) => $a['days_until_bday'] <=> $b['days_until_bday']);

        $this->view('admin/dashboard', [
            'pageTitle' => Language::current() === 'en' ? 'Tutor Admin Dashboard' : 'টিউটর অ্যাডমিন ড্যাশবোর্ড',
            'activeStudentsCount' => $activeStudentsCount,
            'inactiveStudentsCount' => $inactiveStudentsCount,
            'unpaidCount' => count($unpaidList),
            'paidThisMonth' => $paidThisMonth,
            'pendingReqs' => $pendingReqs,
            'openTickets' => $openTickets,
            'todayClasses' => $todayClasses,
            'activeList' => $activeList,
            'inactiveList' => $inactiveList,
            'unpaidList' => $unpaidList,
            'upcomingBirthdays' => $upcomingBirthdays,
        ], 'admin');
    }

    public function students(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $m = (int)date('n');
        $y = (int)date('Y');
        $q = sanitize($_GET['q'] ?? '');
        $filter = sanitize($_GET['filter'] ?? 'all');

        $sql = "SELECT s.*, u.status AS user_status, b.name_bn AS batch_name_bn, c.title_bn AS course_title_bn,
                       fi.status AS fee_status
                FROM students s
                INNER JOIN users u ON s.user_id = u.id
                LEFT JOIN batches b ON s.batch_id = b.id
                LEFT JOIN courses c ON s.course_id = c.id
                LEFT JOIN fee_invoices fi ON fi.student_id = s.id AND fi.billing_month = {$m} AND fi.billing_year = {$y}
                WHERE 1=1";

        $params = [];
        if ($q !== '') {
            $sql .= ' AND (s.student_id LIKE :q OR s.name_bn LIKE :q2 OR s.name_en LIKE :q3 OR s.hometown_city LIKE :q4)';
            $like = '%' . $q . '%';
            $params = ['q' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like];
        }
        if ($filter === 'active') {
            $sql .= " AND u.status = 'active'";
        } elseif ($filter === 'inactive') {
            $sql .= " AND u.status != 'active'";
        } elseif ($filter === 'unpaid') {
            $sql .= " AND u.status = 'active' AND (fi.status IS NULL OR fi.status != 'paid')";
        }

        $sql .= ' ORDER BY s.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $this->view('admin/students/index', [
            'pageTitle' => Language::current() === 'en' ? 'Student Directory' : 'শিক্ষার্থী ডিরেক্টরি',
            'students' => $stmt->fetchAll(),
            'q' => $q,
            'filter' => $filter,
        ], 'admin');
    }

    public function toggleStudentStatus(string $id): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT u.id, u.status FROM users u INNER JOIN students s ON s.user_id = u.id WHERE s.id = :sid LIMIT 1');
        $stmt->execute(['sid' => (int)$id]);
        $user = $stmt->fetch();
        if ($user) {
            $newStatus = $user['status'] === 'active' ? 'suspended' : 'active';
            $upd = $pdo->prepare('UPDATE users SET status = :st WHERE id = :uid');
            $upd->execute(['st' => $newStatus, 'uid' => (int)$user['id']]);
            flash('success', 'Student status updated to ' . $newStatus . '.');
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? base_url('admin/students'));
    }

    public function reRegisterStudent(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/students'));
        }
        $studentPk = (int)($_POST['student_id'] ?? 0);
        if ($studentPk > 0) {
            $pdo = Database::getInstance()->getConnection();
            $stmt = $pdo->prepare('SELECT s.*, c.monthly_fee FROM students s LEFT JOIN courses c ON s.course_id = c.id WHERE s.id = ? LIMIT 1');
            $stmt->execute([$studentPk]);
            $stu = $stmt->fetch();
            if ($stu) {
                $regFee = (float)CmsContent::getSetting('registration_fee', '500');
                $halfReg = $regFee / 2.0;
                $monthly = (float)($stu['monthly_fee'] ?? 800.0);
                $totalRejoin = $halfReg + $monthly;
                $invNo = 'REJOIN-' . date('Ym') . '-' . $studentPk . '-' . substr(bin2hex(random_bytes(2)), 0, 3);
                $pdo->prepare("
                    INSERT INTO fee_invoices (invoice_no, student_id, billing_month, billing_year, amount, invoice_type, due_date, status, payment_method, note, paid_at)
                    VALUES (?, ?, ?, ?, ?, 're_registration', CURDATE(), 'paid', 'manual', ?, NOW())
                ")->execute([
                    $invNo,
                    $studentPk,
                    (int)date('n'),
                    (int)date('Y'),
                    $totalRejoin,
                    'Re-registration: 50% Reg Fee (₹' . $halfReg . ') + Monthly Fee (₹' . $monthly . ')',
                ]);
                $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([(int)$stu['user_id']]);
                $pdo->prepare('UPDATE students SET re_registration_required = 0, break_months = 0 WHERE id = ?')->execute([$studentPk]);
                flash('success', 'Student re-registered (₹' . number_format($totalRejoin, 0) . ' recorded) and reactivated.');
            }
        }
        $this->redirect(base_url('admin/students'));
    }

    public function approveProfileEdit(string $id): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT pending_profile_json FROM students WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => (int)$id]);
        $json = $stmt->fetchColumn();
        if ($json) {
            $data = json_decode((string)$json, true);
            if ($data) {
                $upd = $pdo->prepare('UPDATE students SET name_bn = :nbn, name_en = :nen, guardian_name_bn = :g, guardian_name_en = :g2, pending_profile_json = NULL WHERE id = :id');
                $upd->execute([
                    'nbn' => $data['name_bn'], 'nen' => $data['name_en'],
                    'g' => $data['guardian_name'], 'g2' => $data['guardian_name'],
                    'id' => (int)$id,
                ]);
            }
        }
        flash('success', 'Student legal/certificate profile update approved.');
        $this->redirect(base_url('admin/students'));
    }

    public function announcements(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $list = $pdo->query('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 30')->fetchAll();

        $this->view('admin/announcements', [
            'pageTitle' => Language::current() === 'en' ? 'Targeted Announcements & Meet Publisher' : 'নোটিশ ও গুগল মিট পাবলিশার',
            'announcements' => $list,
            'batches' => Batch::getAllBatches(),
            'courses' => Batch::getActiveCourses(),
        ], 'admin');
    }

    public function storeAnnouncement(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/announcements'));
        }

        Announcement::create([
            'target_type' => sanitize($_POST['target_type'] ?? 'all'),
            'target_id' => $_POST['target_id'] ?: null,
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'content_bn' => sanitize($_POST['content_bn'] ?? ''),
            'content_en' => sanitize($_POST['content_en'] ?? ''),
            'meet_link' => sanitize($_POST['meet_link'] ?? ''),
            'is_highlighted' => isset($_POST['is_highlighted']),
        ]);

        flash('success', 'Announcement published (15th-of-month fee gate enforced automatically).');
        $this->redirect(base_url('admin/announcements'));
    }

    public function cms(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $sections = $pdo->query('SELECT * FROM cms_pages ORDER BY page_key ASC, section_key ASC')->fetchAll();

        $this->view('admin/cms/edit_page', [
            'pageTitle' => Language::current() === 'en' ? 'Bilingual Website CMS' : 'ওয়েবসাইট CMS এডিটর',
            'sections' => $sections,
        ], 'admin');
    }

    public function saveCms(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/cms'));
        }
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('UPDATE cms_pages SET content_bn = :cbn, content_en = :cen WHERE id = :id');
        $stmt->execute([
            'cbn' => $_POST['content_bn'] ?? '',
            'cen' => $_POST['content_en'] ?? '',
            'id' => (int)$_POST['id'],
        ]);
        flash('success', 'CMS content updated.');
        $this->redirect(base_url('admin/cms'));
    }

    public function settings(): void
    {
        Auth::requireRole('admin');
        $keys = [
            'contact_email', 'whatsapp_number', 'personal_slot_duration_minutes', 'registration_fee', 'fee_gate_day',
            'cashfree_env', 'cashfree_app_id', 'cashfree_secret_key', 'cashfree_webhook_secret',
            'google_client_id', 'google_client_secret',
            'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'smtp_from_email', 'smtp_from_name',
        ];
        $s = [];
        foreach ($keys as $k) {
            $s[$k] = CmsContent::getSetting($k, '');
        }
        $this->view('admin/settings', [
            'pageTitle' => Language::current() === 'en' ? 'System Settings' : 'সিস্টেম সেটিংস',
            's' => $s,
        ], 'admin');
    }

    public function saveSettings(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/settings'));
        }
        $keys = [
            'contact_email', 'whatsapp_number', 'personal_slot_duration_minutes', 'registration_fee', 'fee_gate_day',
            'cashfree_env', 'cashfree_app_id', 'cashfree_secret_key', 'cashfree_webhook_secret',
            'google_client_id', 'google_client_secret',
            'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'smtp_from_email', 'smtp_from_name',
        ];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                CmsContent::saveSetting($k, trim((string)$_POST[$k]));
            }
        }
        flash('success', Language::current() === 'en' ? 'System settings saved successfully.' : 'সিস্টেম সেটিংস সফলভাবে সংরক্ষিত হয়েছে।');
        $this->redirect(base_url('admin/settings'));
    }

    public function studentProfile(string $id): void
    {
        Auth::requireRole('admin');
        $stuPk = (int)$id;
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "SELECT s.*, u.status AS user_status, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en,
                    c.title_bn AS course_title_bn, c.title_en AS course_title_en
             FROM students s
             INNER JOIN users u ON s.user_id = u.id
             LEFT JOIN batches b ON s.batch_id = b.id
             LEFT JOIN courses c ON s.course_id = c.id
             WHERE s.id = ? LIMIT 1"
        );
        $stmt->execute([$stuPk]);
        $student = $stmt->fetch();
        if (!$student) {
            flash('error', 'Student not found.');
            $this->redirect(base_url('admin/students'));
        }

        $certStmt = $pdo->prepare('SELECT * FROM certificates WHERE student_id = ? ORDER BY issue_date DESC, id DESC');
        $certStmt->execute([$stuPk]);
        $certificates = $certStmt->fetchAll();

        $attData = Attendance::getForStudent($stuPk, 30);

        $this->view('admin/students/show', [
            'pageTitle' => $student['student_id'] . ' — ' . Language::field($student, 'name'),
            'student' => $student,
            'certificates' => $certificates,
            'attRecords' => $attData['records'],
            'attSummary' => $attData['summary'],
        ], 'admin');
    }

    public function uploadStudentCertificate(string $id): void
    {
        Auth::requireRole('admin');
        $stuPk = (int)$id;
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/students/' . $stuPk));
        }
        try {
            $certNo = Certificate::uploadManualCertificate(
                $stuPk,
                sanitize($_POST['title_bn'] ?? 'বোর্ড পরীক্ষা সার্টিফিকেট'),
                sanitize($_POST['title_en'] ?? 'Board Exam Certificate'),
                $_FILES['certificate_file'] ?? []
            );
            flash('success', Language::current() === 'en'
                ? 'Board Certificate uploaded (' . $certNo . ').'
                : 'বোর্ড সার্টিফিকেট আপলোড হয়েছে (' . $certNo . ')।');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect(base_url('admin/students/' . $stuPk));
    }

    public function markStudentAttendance(string $id): void
    {
        Auth::requireRole('admin');
        $stuPk = (int)$id;
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/students/' . $stuPk));
        }
        $pdo = Database::getInstance()->getConnection();
        $batchId = $pdo->prepare('SELECT batch_id FROM students WHERE id = ? LIMIT 1');
        $batchId->execute([$stuPk]);
        $bid = $batchId->fetchColumn();

        $date = sanitize($_POST['attendance_date'] ?? date('Y-m-d')) ?: date('Y-m-d');
        $status = sanitize($_POST['status'] ?? 'present');
        $remarks = sanitize($_POST['remarks'] ?? '');

        Attendance::markSingle($stuPk, $bid ? (int)$bid : null, $date, $status, $remarks, (int)Auth::id());
        flash('success', Language::current() === 'en' ? 'Attendance marked for ' . $date . '.' : $date . ' তারিখের উপস্থিতি সংরক্ষিত হয়েছে।');
        $this->redirect(base_url('admin/students/' . $stuPk));
    }
}
