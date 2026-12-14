<?php
declare(strict_types=1);

/**
 * Session-Based Authentication & Role Guard
 */
class Auth
{
    private static string $lastError = '';

    public static function lastError(): string
    {
        return self::$lastError;
    }

    public static function attempt(string $email, string $password): bool
    {
        self::$lastError = '';
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id, email, password_hash, role, status, email_verified_at, admin_approved_at FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            self::$lastError = __('invalid_credentials');
            return false;
        }

        if ($user['role'] === 'student') {
            if (empty($user['email_verified_at'])) {
                self::$lastError = Language::current() === 'en'
                    ? 'Please verify your email address first using the link sent to your inbox.'
                    : 'অনুগ্রহ করে প্রথমে আপনার ইমেইলে পাঠানো ভেরিফিকেশন লিংকে ক্লিক করে ইমেইল যাচাই করুন।';
                return false;
            }
            if (empty($user['admin_approved_at']) || $user['status'] === 'pending') {
                self::$lastError = Language::current() === 'en'
                    ? 'Your email is verified, and your account is awaiting Admin approval before you can log in.'
                    : 'আপনার ইমেইল যাচাই সম্পন্ন হয়েছে। অ্যাডমিন অনুমোদনের পরই আপনি লগইন করতে পারবেন।';
                return false;
            }
        }

        if ($user['status'] !== 'active') {
            self::$lastError = Language::current() === 'en'
                ? 'Your account is currently inactive or cancelled. Please contact Admin.'
                : 'আপনার অ্যাকাউন্টটি বর্তমানে নিষ্ক্রিয় বা বাতিল অবস্থায় আছে। অ্যাডমিনের সাথে যোগাযোগ করুন।';
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        return true;
    }

    public static function loginUserById(int $userId, string $email, string $role): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $role;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    public static function requireRole(string $role): void
    {
        if (!self::check() || self::role() !== $role) {
            header('Location: ' . base_url('login'));
            exit;
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
