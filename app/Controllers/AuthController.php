<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Models/Merchandise.php';
require_once APP_PATH . '/Models/CmsContent.php';
require_once APP_PATH . '/Services/MailService.php';

/**
 * Authentication & Bilingual Switch Controller
 */
class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::role() === 'admin' ? base_url('admin/dashboard') : base_url('student/dashboard'));
        }
        $this->view('auth/login', ['pageTitle' => __('login_title')]);
    }

    public function login(): void
    {
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('login'));
        }

        $email = sanitize($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (Auth::attempt($email, $password)) {
            $target = Auth::role() === 'admin' ? base_url('admin/dashboard') : base_url('student/dashboard');
            $this->redirect($target);
        }

        flash('error', Auth::lastError() ?: __('invalid_credentials'));
        $this->redirect(base_url('login'));
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect(base_url('student/dashboard'));
        }

        $pdo = Database::getInstance()->getConnection();
        $courses = $pdo->query('SELECT id, slug, title_bn, title_en, monthly_fee FROM courses WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
        $batches = $pdo->query(
            "SELECT b.id, b.course_id, b.name_bn, b.name_en, b.batch_type, b.day_of_week, b.start_time, b.end_time, b.max_students,
                    (SELECT COUNT(*) FROM students s INNER JOIN users u ON s.user_id = u.id WHERE s.batch_id = b.id AND u.status IN ('active','pending')) AS enrolled_count
             FROM batches b
             WHERE b.is_active = 1
             ORDER BY FIELD(b.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), b.start_time ASC"
        )->fetchAll();
        $merchProducts = Merchandise::allProducts(true);

        $this->view('auth/register', [
            'pageTitle' => __('register_title'),
            'courses' => $courses,
            'batches' => $batches,
            'merchProducts' => $merchProducts,
            'preCourseId' => (int)($_GET['course_id'] ?? 0),
            'preType' => sanitize($_GET['type'] ?? ''),
            'preBatchId' => (int)($_GET['batch_id'] ?? 0),
        ]);
    }

    public function register(): void
    {
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('register'));
        }

        $email = sanitize($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (Student::emailExists($email)) {
            flash('error', __('email_exists'));
            $this->redirect(base_url('register'));
        }

        try {
            $photoUrl = !empty($_FILES['photo']) ? Student::uploadPhoto($_FILES['photo']) : null;
            $batchId = !empty($_POST['batch_id']) ? (int)$_POST['batch_id'] : null;
            $batchSummary = 'Pending Tutor Assignment';
            if ($batchId) {
                $pdo = Database::getInstance()->getConnection();
                $bStmt = $pdo->prepare(
                    "SELECT b.*, (SELECT COUNT(*) FROM students s INNER JOIN users u ON s.user_id = u.id WHERE s.batch_id = b.id AND u.status IN ('active','pending')) AS enrolled_count
                     FROM batches b WHERE b.id = ? AND b.is_active = 1 LIMIT 1"
                );
                $bStmt->execute([$batchId]);
                $bRow = $bStmt->fetch();
                if (!$bRow) {
                    $batchId = null;
                } elseif ((int)$bRow['enrolled_count'] >= (int)$bRow['max_students']) {
                    throw new RuntimeException(Language::current() === 'en'
                        ? 'Selected batch/slot is already full. Please choose another available timing.'
                        : 'নির্বাচিত ব্যাচ/স্লটটি ইতিমধ্যে পূর্ণ হয়ে গেছে। অনুগ্রহ করে অন্য একটি সময় বেছে নিন।');
                } else {
                    $batchSummary = $bRow['name_en'] . ' (' . $bRow['day_of_week'] . ' ' . substr($bRow['start_time'], 0, 5) . '–' . substr($bRow['end_time'], 0, 5) . ')';
                }
            }

            $nameEn = sanitize($_POST['name_en'] ?? $_POST['name_bn'] ?? '');
            $nameBn = sanitize($_POST['name_bn'] ?? '') ?: $nameEn;

            $created = Student::createMasterProfile([
                'email' => $email,
                'password' => $password,
                'name_bn' => $nameBn,
                'name_en' => $nameEn,
                'guardian_name' => sanitize($_POST['guardian_name'] ?? ''),
                'dob' => sanitize($_POST['dob'] ?? ''),
                'phone_whatsapp' => sanitize($_POST['phone_whatsapp'] ?? ''),
                'hometown_city' => sanitize($_POST['hometown_city'] ?? ''),
                'hometown_district' => sanitize($_POST['hometown_district'] ?? ''),
                'hometown_state' => sanitize($_POST['hometown_state'] ?? ''),
                'hometown_country' => sanitize($_POST['hometown_country'] ?? 'India'),
                'address' => sanitize($_POST['address'] ?? ''),
                'course_id' => $_POST['course_id'] ?? null,
                'batch_id' => $batchId,
                'class_type' => sanitize($_POST['class_type'] ?? 'group'),
                'tshirt_size' => sanitize($_POST['tshirt_size'] ?? 'M'),
                'uttoriyo_size' => sanitize($_POST['uttoriyo_size'] ?? 'Standard'),
                'photo_url' => $photoUrl,
            ]);

            $selectedMerch = $_POST['merch_product_ids'] ?? [];
            $merchSizes = $_POST['merch_sizes'] ?? [];
            if (!empty($selectedMerch)) {
                $selections = [];
                foreach ((array)$selectedMerch as $pid) {
                    $pidInt = (int)$pid;
                    if ($pidInt > 0) {
                        $selections[] = [
                            'product_id' => $pidInt,
                            'size_label' => sanitize($merchSizes[$pidInt] ?? 'Standard'),
                            'quantity' => 1,
                        ];
                    }
                }
                if (!empty($selections)) {
                    Merchandise::createOrder([
                        'student_id' => (int)$created['student_pk'],
                        'user_id' => (int)$created['user_id'],
                        'order_source' => 'admission',
                        'payment_method' => 'manual',
                        'shipping_address' => sanitize($_POST['address'] ?? ''),
                        'phone_whatsapp' => sanitize($_POST['phone_whatsapp'] ?? ''),
                    ], $selections);
                }
            }

            // Send Verification Email to Student (do NOT auto-login; requires Email Verify + Admin Approval)
            $verifyUrl = abs_url('verify-email/' . $created['verify_token']);
            MailService::send(
                $email,
                'Verify Your Email — Kabyankur Recitation Academy',
                '<h2>Welcome to Kabyankur Recitation Academy</h2>'
                . '<p>Dear ' . e($nameEn) . ',</p>'
                . '<p>Your Student ID is <strong>' . e($created['student_id']) . '</strong>.</p>'
                . '<p><strong>Step 1:</strong> Please verify your email address by clicking the link below:</p>'
                . '<p><a href="' . e($verifyUrl) . '" style="display:inline-block;padding:10px 20px;background:#F5A623;color:#141517;font-weight:bold;text-decoration:none;border-radius:6px;">Verify Email Address →</a></p>'
                . '<p style="font-size:12px;color:#555;">Or copy this link into your browser:<br><a href="' . e($verifyUrl) . '">' . e($verifyUrl) . '</a></p>'
                . '<p><strong>Step 2:</strong> After email verification, our Tutor Admin will review and approve your account before your first login.</p>'
            );

            // Notify Admin of New Registration
            $adminEmail = CmsContent::getSetting('contact_email', 'admin@kabyankur.com');
            $adminStudentsUrl = abs_url('admin/students');
            MailService::send(
                $adminEmail,
                '[Kabyankur] New Student Registration — ' . $created['student_id'],
                '<h3>New Student Registered (Awaiting Verification & Approval)</h3>'
                . '<p><strong>Student ID:</strong> ' . e($created['student_id']) . '</p>'
                . '<p><strong>Name:</strong> ' . e($nameEn) . '</p>'
                . '<p><strong>Email:</strong> ' . e($email) . ' | <strong>WhatsApp:</strong> ' . e(sanitize($_POST['phone_whatsapp'] ?? '')) . '</p>'
                . '<p><strong>Selected Slot:</strong> ' . e($batchSummary) . '</p>'
                . '<p><a href="' . e($adminStudentsUrl) . '">Review & Approve in Admin Panel →</a></p>'
            );

            $_SESSION['pending_verify_email'] = $email;
            flash('success', Language::current() === 'en'
                ? 'Registration submitted (' . $created['student_id'] . ')! Please check your email to verify your address. Admin approval is also required before login.'
                : 'নিবন্ধন জমা হয়েছে (' . $created['student_id'] . ')! অনুগ্রহ করে আপনার ইমেইল যাচাই করুন। অ্যাডমিন অনুমোদনের পরই আপনি লগইন করতে পারবেন।');
            $this->redirect(base_url('verify-pending'));
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            $this->redirect(base_url('register'));
        }
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect(base_url('login'));
    }

    public function verifyPending(): void
    {
        $this->view('auth/verify_pending', [
            'pageTitle' => Language::current() === 'en' ? 'Verify Your Email' : 'ইমেইল যাচাইকরণ',
            'pendingEmail' => $_SESSION['pending_verify_email'] ?? '',
        ]);
    }

    public function verifyEmail(string $token = ''): void
    {
        $tok = trim(sanitize($token !== '' ? $token : (string)($_GET['token'] ?? '')));
        if ($tok === '') {
            flash('error', Language::current() === 'en' ? 'Verification token is missing.' : 'ভেরিফিকেশন টোকেন অনুপস্থিত।');
            $this->redirect(base_url('login'));
        }
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id, email, admin_approved_at FROM users WHERE email_verify_token = ? LIMIT 1');
        $stmt->execute([$tok]);
        $user = $stmt->fetch();

        if (!$user) {
            flash('error', Language::current() === 'en' ? 'Invalid or expired verification link.' : 'ভেরিফিকেশন লিংকটি অবৈধ বা মেয়াদোত্তীর্ণ।');
            $this->redirect(base_url('login'));
        }

        if (!empty($user['admin_approved_at'])) {
            $pdo->prepare("UPDATE users SET email_verified_at = NOW(), email_verify_token = NULL, status = 'active' WHERE id = ?")->execute([(int)$user['id']]);
            flash('success', Language::current() === 'en' ? 'Email verified and Admin approved! You can now log in.' : 'ইমেইল যাচাই ও অ্যাডমিন অনুমোদন সম্পন্ন! এখন লগইন করুন।');
        } else {
            $pdo->prepare("UPDATE users SET email_verified_at = NOW(), email_verify_token = NULL WHERE id = ?")->execute([(int)$user['id']]);
            flash('success', Language::current() === 'en'
                ? 'Email verified! Your account is now pending Admin approval before you can log in.'
                : 'ইমেইল যাচাই সম্পন্ন হয়েছে! অ্যাডমিন অনুমোদনের পর আপনি লগইন করতে পারবেন।');
        }
        $this->redirect(base_url('login'));
    }

    public function resendVerification(): void
    {
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('verify-pending'));
        }
        $email = strtolower(sanitize($_POST['email'] ?? ''));
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id, email, email_verified_at FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && empty($user['email_verified_at'])) {
            $tok = bin2hex(random_bytes(32));
            $pdo->prepare('UPDATE users SET email_verify_token = ? WHERE id = ?')->execute([$tok, (int)$user['id']]);
            $resendUrl = abs_url('verify-email/' . $tok);
            MailService::send(
                $email,
                'Verify Your Email — Kabyankur Recitation Academy',
                '<p>Click here to verify your email: <a href="' . e($resendUrl) . '">Verify Email →</a></p>'
                . '<p style="font-size:12px;color:#555;">Or copy this link: <a href="' . e($resendUrl) . '">' . e($resendUrl) . '</a></p>'
            );
        }
        $_SESSION['pending_verify_email'] = $email;
        flash('success', Language::current() === 'en' ? 'If your account is unverified, a new verification email has been sent.' : 'আপনার অ্যাকাউন্ট যাচাই না হয়ে থাকলে নতুন ভেরিফিকেশন ইমেইল পাঠানো হয়েছে।');
        $this->redirect(base_url('verify-pending'));
    }

    public function switchLang(string $code): void
    {
        Language::set($code);
        $back = $_SERVER['HTTP_REFERER'] ?? base_url();
        $this->redirect($back);
    }
}
