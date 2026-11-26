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
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/View.php';

$router = new Router();

// Health Check Endpoint
$router->get('/api/health', function () {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'ok',
        'app' => 'Kabyankur Recitation Academy',
        'php_version' => PHP_VERSION,
        'timestamp' => date('c'),
    ]);
});

// Temporary Root Route until HomeController is wired in Step 3
$router->get('/', function () {
    readfile(PUBLIC_PATH . '/mockup_home_v3.html');
});

$router->dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
