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

        $sql = "SELECT s.*, u.status AS user_status, u.email_verified_at, u.admin_approved_at,
                       b.name_bn AS batch_name_bn, c.title_bn AS course_title_bn, fi.status AS fee_status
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
        } elseif ($filter === 'pending') {
            $sql .= " AND (u.status = 'pending' OR u.admin_approved_at IS NULL)";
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
            $upd = $pdo->prepare('UPDATE users SET status = :st, admin_approved_at = IF(:st2 = "active", COALESCE(admin_approved_at, NOW()), admin_approved_at) WHERE id = :uid');
            $upd->execute(['st' => $newStatus, 'st2' => $newStatus, 'uid' => (int)$user['id']]);
            flash('success', 'Student status updated to ' . $newStatus . '.');
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? base_url('admin/students'));
    }

    public function approveAccount(string $id): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT u.id, u.email, u.email_verified_at, s.name_bn, s.name_en, s.student_id FROM users u INNER JOIN students s ON s.user_id = u.id WHERE s.id = :sid LIMIT 1');
        $stmt->execute(['sid' => (int)$id]);
        $row = $stmt->fetch();
        if ($row) {
            $hasEmailVerified = !empty($row['email_verified_at']);
            $newStatus = $hasEmailVerified ? 'active' : 'pending';
            $pdo->prepare('UPDATE users SET admin_approved_at = NOW(), status = ? WHERE id = ?')->execute([$newStatus, (int)$row['id']]);

            require_once APP_PATH . '/Services/MailService.php';
            if ($hasEmailVerified) {
                MailService::send(
                    $row['email'],
                    'Account Approved — Kabyankur Recitation Academy',
                    '<h2>Your Account is Approved!</h2><p>Dear ' . e($row['name_en'] ?: $row['name_bn']) . ',</p><p>Your Student ID <strong>' . e($row['student_id']) . '</strong> is now active. You can log in at <a href="' . e(base_url('login')) . '">' . e(base_url('login')) . '</a>.</p>'
                );
                flash('success', 'Student approved & activated! Approval email sent.');
            } else {
                flash('success', 'Admin approval recorded! Account will activate once the student also clicks their email verification link.');
            }
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? base_url('admin/students'));
    }

    public function downloadCsvTemplate(): void
    {
        Auth::requireRole('admin');
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="kabyankur_students_template.csv"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, ['name_bn', 'name_en', 'email', 'phone_whatsapp', 'dob', 'guardian_name', 'course_slug', 'batch_name', 'class_type', 'address', 'password']);
        fputcsv($out, ['অহনা সেন', 'Ahana Sen', 'ahana@example.com', '9876543210', '2016-05-12', 'Subrata Sen', 'kisholoy', 'Kisholoy + Sobujer Obhijaan Batch 1 (Tuesday)', 'group', 'Kolkata', 'Kabyankur@123']);
        fclose($out);
        exit;
    }

    public function importStudentsCsv(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/students'));
        }
        $file = $_FILES['csv_file'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('error', 'Please upload a valid CSV file.');
            $this->redirect(base_url('admin/students'));
        }

        require_once APP_PATH . '/Models/Student.php';
        require_once APP_PATH . '/Services/MailService.php';
        $sendWelcome = !empty($_POST['send_welcome_email']);
        $pdo = Database::getInstance()->getConnection();

        $courses = [];
        foreach ($pdo->query('SELECT id, slug FROM courses')->fetchAll() as $c) {
            $courses[strtolower($c['slug'])] = (int)$c['id'];
        }
        $batches = [];
        foreach ($pdo->query('SELECT id, name_en, name_bn FROM batches')->fetchAll() as $b) {
            if (!empty($b['name_en'])) $batches[strtolower(trim($b['name_en']))] = (int)$b['id'];
            if (!empty($b['name_bn'])) $batches[strtolower(trim($b['name_bn']))] = (int)$b['id'];
        }

        $handle = fopen($file['tmp_name'], 'r');
        if (!$handle) {
            flash('error', 'Could not read CSV file.');
            $this->redirect(base_url('admin/students'));
        }

        $header = fgetcsv($handle);
        if ($header) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$header[0]);
        }
        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 3) continue;
            $data = array_combine(array_map('trim', $header), array_pad($row, count($header), ''));
            $email = strtolower(trim((string)($data['email'] ?? '')));
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || Student::emailExists($email)) {
                $skipped++;
                continue;
            }
            $pass = trim((string)($data['password'] ?? '')) ?: 'Kabyankur@123';
            $courseSlug = strtolower(trim((string)($data['course_slug'] ?? '')));
            $batchKey = strtolower(trim((string)($data['batch_name'] ?? '')));

            $created = Student::createMasterProfile([
                'email' => $email,
                'password' => $pass,
                'name_bn' => trim((string)($data['name_bn'] ?? '')) ?: trim((string)($data['name_en'] ?? 'Student')),
                'name_en' => trim((string)($data['name_en'] ?? '')) ?: trim((string)($data['name_bn'] ?? 'Student')),
                'phone_whatsapp' => trim((string)($data['phone_whatsapp'] ?? '')) ?: '0000000000',
                'dob' => trim((string)($data['dob'] ?? '')),
                'guardian_name' => trim((string)($data['guardian_name'] ?? '')),
                'address' => trim((string)($data['address'] ?? '')),
                'course_id' => $courses[$courseSlug] ?? null,
                'class_type' => (strtolower(trim((string)($data['class_type'] ?? 'group'))) === 'personal') ? 'personal' : 'group',
                'auto_approve' => true,
            ]);

            if ($batchKey !== '' && isset($batches[$batchKey])) {
                Batch::assignStudent((int)$created['student_pk'], $batches[$batchKey]);
            }

            if ($sendWelcome) {
                MailService::send(
                    $email,
                    'Your Kabyankur Portal Login Details — ' . $created['student_id'],
                    '<h2>Welcome to Kabyankur Recitation Academy</h2>'
                    . '<p>Your Student Portal account is active.</p>'
                    . '<p><strong>Login URL:</strong> <a href="' . e(base_url('login')) . '">' . e(base_url('login')) . '</a><br>'
                    . '<strong>Email:</strong> ' . e($email) . '<br>'
                    . '<strong>Temporary Password:</strong> ' . e($pass) . '</p>'
                );
            }
            $imported++;
        }
        fclose($handle);
        flash('success', "CSV Import complete: {$imported} student(s) imported & activated, {$skipped} skipped (duplicate/invalid email).");
        $this->redirect(base_url('admin/students'));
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
        $list = Announcement::getAllAdmin(40);
        $students = $pdo->query(
            "SELECT s.id, s.student_id, s.name_bn, s.name_en, s.class_type, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en
             FROM students s
             INNER JOIN users u ON s.user_id = u.id
             LEFT JOIN batches b ON s.batch_id = b.id
             WHERE u.status IN ('active', 'pending_approval')
             ORDER BY s.class_type DESC, s.name_en ASC, s.name_bn ASC"
        )->fetchAll();

        $this->view('admin/announcements', [
            'pageTitle' => Language::current() === 'en' ? 'Targeted Announcements & Meet Publisher' : 'নোটিশ ও গুগল মিট পাবলিশার',
            'announcements' => $list,
            'batches' => Batch::getAllBatches(),
            'courses' => Batch::getActiveCourses(),
            'students' => $students,
        ], 'admin');
    }

    public function storeAnnouncement(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/announcements'));
        }

        $targetType = sanitize($_POST['target_type'] ?? 'all');
        if (!in_array($targetType, ['all', 'batch', 'personal', 'student', 'course'], true)) {
            $targetType = 'all';
        }

        $targetId = !empty($_POST['target_id']) ? (int)$_POST['target_id'] : null;
        $targetStudentIdsStr = null;

        if ($targetType === 'student') {
            $rawStudentIds = $_POST['target_student_ids'] ?? [];
            if (!is_array($rawStudentIds)) {
                $rawStudentIds = [$rawStudentIds];
            }
            $cleanIds = array_values(array_unique(array_filter(array_map('intval', $rawStudentIds), static fn($v) => $v > 0)));
            if (empty($cleanIds) && $targetId && $targetId > 0) {
                $cleanIds = [$targetId];
            }
            if (empty($cleanIds)) {
                flash('error', Language::current() === 'en' ? 'Please select at least one student for a specialized announcement.' : 'অনুগ্রহ করে অন্তত একজন শিক্ষার্থী নির্বাচন করুন।');
                $this->redirect(base_url('admin/announcements'));
            }
            $targetId = $cleanIds[0];
            $targetStudentIdsStr = implode(',', $cleanIds);
        } elseif ($targetType === 'batch' || $targetType === 'course') {
            if (!$targetId || $targetId <= 0) {
                flash('error', Language::current() === 'en' ? 'Please select a target batch or course.' : 'অনুগ্রহ করে নির্দিষ্ট ব্যাচ বা বিভাগ নির্বাচন করুন।');
                $this->redirect(base_url('admin/announcements'));
            }
        } else {
            $targetId = null;
        }

        $classDate = sanitize($_POST['class_date'] ?? '');
        $classTime = sanitize($_POST['class_time'] ?? '');

        Announcement::create([
            'target_type' => $targetType,
            'target_id' => $targetId,
            'target_student_ids' => $targetStudentIdsStr,
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'content_bn' => sanitize($_POST['content_bn'] ?? ''),
            'content_en' => sanitize($_POST['content_en'] ?? ''),
            'class_date' => $classDate ?: null,
            'class_time' => $classTime ?: null,
            'meet_link' => sanitize($_POST['meet_link'] ?? ''),
            'is_highlighted' => isset($_POST['is_highlighted']),
        ]);

        flash('success', Language::current() === 'en'
            ? 'Announcement & class detail published (15th-of-month fee gate applied automatically).'
            : 'নোটিশ ও ক্লাসের বিবরণ সফলভাবে প্রকাশিত হয়েছে (বকেয়া ফি গেট স্বয়ংক্রিয়ভাবে প্রযোজ্য)।');
        $this->redirect(base_url('admin/announcements'));
    }

    public function deleteAnnouncement(string $id): void
    {
        Auth::requireRole('admin');
        Announcement::deleteById((int)$id);
        flash('success', Language::current() === 'en' ? 'Announcement removed.' : 'নোটিশ মুছে ফেলা হয়েছে।');
        $this->redirect(base_url('admin/announcements'));
    }

    public function cms(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $sections = $pdo->query('SELECT * FROM cms_pages ORDER BY page_key ASC, section_key ASC')->fetchAll();
        $reviews = [];
        $voiceSamples = [];
        try {
            $reviews = $pdo->query('SELECT * FROM reviews ORDER BY sort_order ASC, id DESC')->fetchAll();
            $voiceSamples = $pdo->query('SELECT * FROM voice_samples ORDER BY sort_order ASC, id DESC')->fetchAll();
        } catch (Throwable $e) {
            $reviews = [];
            $voiceSamples = [];
        }

        $this->view('admin/cms/edit_page', [
            'pageTitle' => Language::current() === 'en' ? 'Bilingual Website CMS' : 'ওয়েবসাইট CMS এডিটর',
            'sections' => $sections,
            'reviews' => $reviews,
            'voiceSamples' => $voiceSamples,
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

    public function addReview(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/cms'));
        }
        $pdo = Database::getInstance()->getConnection();
        $name = sanitize($_POST['reviewer_name'] ?? '');
        $role = sanitize($_POST['reviewer_role'] ?? 'Google Review');
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $text = trim((string)($_POST['review_text'] ?? ''));

        $added = 0;
        $files = $_FILES['screenshots'] ?? null;
        if ($files && !empty($files['name'])) {
            $names = is_array($files['name']) ? $files['name'] : [$files['name']];
            $tmps = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
            $errs = is_array($files['error']) ? $files['error'] : [$files['error']];
            $dir = PUBLIC_PATH . '/uploads/reviews';
            if (!is_dir($dir)) mkdir($dir, 0775, true);
            $stmt = $pdo->prepare('INSERT INTO reviews (reviewer_name, reviewer_role, rating, review_text, screenshot_url, source, is_published) VALUES (?, ?, ?, ?, ?, ?, 1)');
            foreach ($names as $i => $origName) {
                if (($errs[$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
                $ext = strtolower(pathinfo((string)$origName, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) continue;
                $fname = 'rev_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($tmps[$i], $dir . '/' . $fname)) {
                    $stmt->execute([$name ?: 'Google Review', $role, $rating, $text ?: null, base_url('uploads/reviews/' . $fname), 'Google Maps']);
                    $added++;
                }
            }
        }

        if ($added === 0 && $text !== '') {
            $stmt = $pdo->prepare('INSERT INTO reviews (reviewer_name, reviewer_role, rating, review_text, screenshot_url, source, is_published) VALUES (?, ?, ?, ?, NULL, ?, 1)');
            $stmt->execute([$name ?: 'Google Review', $role, $rating, $text, 'Google Maps']);
            $added = 1;
        }

        flash($added > 0 ? 'success' : 'error', $added > 0 ? "{$added} review(s) added to homepage slider." : 'Please upload review screenshot(s) or enter review text.');
        $this->redirect(base_url('admin/cms'));
    }

    public function deleteReview(string $id): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $pdo->prepare('DELETE FROM reviews WHERE id = ?')->execute([(int)$id]);
        flash('success', 'Review removed.');
        $this->redirect(base_url('admin/cms'));
    }

    public function addVoiceSample(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/cms'));
        }
        $audioUrl = sanitize($_POST['audio_url'] ?? '');
        $file = $_FILES['audio_file'] ?? null;
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['mp3', 'wav', 'm4a', 'ogg', 'webm'], true)) {
                $dir = PUBLIC_PATH . '/uploads/samples';
                if (!is_dir($dir)) mkdir($dir, 0775, true);
                $fname = 'sample_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $dir . '/' . $fname)) {
                    $audioUrl = base_url('uploads/samples/' . $fname);
                }
            }
        }
        if ($audioUrl === '') {
            flash('error', 'Please upload an audio file (MP3/WAV/M4A/OGG) or provide an audio URL.');
            $this->redirect(base_url('admin/cms'));
        }
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('INSERT INTO voice_samples (title_bn, title_en, subtitle_bn, subtitle_en, audio_url, is_published) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->execute([
            sanitize($_POST['title_bn'] ?? ''),
            sanitize($_POST['title_en'] ?? ''),
            sanitize($_POST['subtitle_bn'] ?? ''),
            sanitize($_POST['subtitle_en'] ?? ''),
            $audioUrl,
        ]);
        flash('success', 'Voice sample added to homepage.');
        $this->redirect(base_url('admin/cms'));
    }

    public function deleteVoiceSample(string $id): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $pdo->prepare('DELETE FROM voice_samples WHERE id = ?')->execute([(int)$id]);
        flash('success', 'Voice sample removed.');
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
