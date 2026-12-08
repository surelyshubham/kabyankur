<?php
declare(strict_types=1);

/**
 * Kabyankur Recitation Academy - Front Controller
 */
session_start();

require_once __DIR__ . '/config/constants.php';
$config = require CONFIG_PATH . '/config.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Kolkata');

require_once CONFIG_PATH . '/database.php';
require_once APP_PATH . '/Core/Language.php';
require_once APP_PATH . '/Core/Auth.php';
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/View.php';
require_once APP_PATH . '/Helpers/functions.php';
require_once APP_PATH . '/Helpers/bengali_numbers.php';

Language::init();

$router = new Router();

// Health Check Endpoint
$router->get('/api/health', function () {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'ok',
        'app' => 'Kabyankur Recitation Academy',
        'php_version' => PHP_VERSION,
        'lang' => Language::current(),
        'timestamp' => date('c'),
    ]);
});

// Authentication & Language Routes
$router->get('/login', ['AuthController', 'showLogin']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/register', ['AuthController', 'showRegister']);
$router->post('/register', ['AuthController', 'register']);
$router->get('/logout', ['AuthController', 'logout']);
$router->get('/lang/{code}', ['AuthController', 'switchLang']);

// Public Website Routes (CMS-Managed)
$router->get('/', ['HomeController', 'index']);
$router->get('/about', ['HomeController', 'about']);
$router->get('/courses', ['HomeController', 'courses']);
$router->get('/slots', ['HomeController', 'slots']);
$router->get('/contact', ['HomeController', 'contact']);
$router->post('/contact', ['HomeController', 'submitInquiry']);

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
