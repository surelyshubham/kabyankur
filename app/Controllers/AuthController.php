<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Models/Merchandise.php';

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

        flash('error', __('invalid_credentials'));
        $this->redirect(base_url('login'));
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect(base_url('student/dashboard'));
        }

        $pdo = Database::getInstance()->getConnection();
        $courses = $pdo->query('SELECT id, title_bn, title_en, monthly_fee FROM courses WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
        $merchProducts = Merchandise::allProducts(true);

        $this->view('auth/register', [
            'pageTitle' => __('register_title'),
            'courses' => $courses,
            'merchProducts' => $merchProducts,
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

            $created = Student::createMasterProfile([
                'email' => $email,
                'password' => $password,
                'name_bn' => sanitize($_POST['name_bn'] ?? ''),
                'name_en' => sanitize($_POST['name_en'] ?? ''),
                'guardian_name' => sanitize($_POST['guardian_name'] ?? ''),
                'dob' => sanitize($_POST['dob'] ?? ''),
                'phone_whatsapp' => sanitize($_POST['phone_whatsapp'] ?? ''),
                'hometown_city' => sanitize($_POST['hometown_city'] ?? ''),
                'hometown_district' => sanitize($_POST['hometown_district'] ?? ''),
                'hometown_state' => sanitize($_POST['hometown_state'] ?? ''),
                'hometown_country' => sanitize($_POST['hometown_country'] ?? 'India'),
                'address' => sanitize($_POST['address'] ?? ''),
                'course_id' => $_POST['course_id'] ?? null,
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

            Auth::loginUserById($created['user_id'], $created['email'], 'student');
            flash('success', __('register_success') . $created['student_id']);
            $this->redirect(base_url('student/dashboard'));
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

    public function switchLang(string $code): void
    {
        Language::set($code);
        $back = $_SERVER['HTTP_REFERER'] ?? base_url();
        $this->redirect($back);
    }
}
