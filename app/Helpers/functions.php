<?php
declare(strict_types=1);

/**
 * Global Helper Functions
 */
function __(string $key, string $default = ''): string
{
    return Language::get($key, $default);
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sanitize(string $value): string
{
    return trim(strip_tags($value));
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function base_url(string $path = ''): string
{
    $config = require CONFIG_PATH . '/config.php';
    if (!empty($config['base_url'])) {
        return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
    }
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($scriptDir === '' || $scriptDir === '/') {
        return '/' . ltrim($path, '/');
    }
    return $scriptDir . '/' . ltrim($path, '/');
}

function abs_url(string $path = ''): string
{
    $config = require CONFIG_PATH . '/config.php';
    if (!empty($config['base_url'])) {
        return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
    }
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'kabyankur.in';
    return $scheme . '://' . $host . '/' . ltrim(base_url($path), '/');
}
