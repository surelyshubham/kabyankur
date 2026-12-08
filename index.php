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

// Google Calendar OAuth & .ics Feed
$router->get('/admin/google/connect', ['GoogleCalendarController', 'connectTutor']);
$router->get('/student/google/connect', ['GoogleCalendarController', 'connectStudent']);
$router->get('/google/callback', ['GoogleCalendarController', 'callback']);
$router->get('/calendar/feed/{token}.ics', ['GoogleCalendarController', 'icsFeed']);

// Student Portal Core (Phase 2)
$router->get('/student/dashboard', ['StudentController', 'dashboard']);
$router->get('/student/announcements', ['StudentController', 'announcements']);
$router->get('/student/profile', ['StudentController', 'profile']);
$router->post('/student/profile', ['StudentController', 'updateProfile']);
$router->get('/student/reschedule', ['ClassScheduleController', 'studentRequestForm']);
$router->post('/student/reschedule', ['ClassScheduleController', 'studentSubmitRequest']);

// Admin Batch & Schedule Management (Phase 2)
$router->get('/admin/batches', ['BatchController', 'index']);
$router->get('/admin/batches/create', ['BatchController', 'createForm']);
$router->post('/admin/batches/create', ['BatchController', 'store']);
$router->post('/admin/batches/assign', ['BatchController', 'assignStudent']);
$router->get('/admin/schedule', ['ClassScheduleController', 'adminIndex']);
$router->post('/admin/schedule/create', ['ClassScheduleController', 'adminCreateSession']);
$router->post('/admin/schedule/cancel', ['ClassScheduleController', 'adminCancelSession']);
$router->post('/admin/schedule/reschedule', ['ClassScheduleController', 'adminRescheduleSession']);
$router->post('/admin/schedule/decide', ['ClassScheduleController', 'adminDecideRequest']);

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
