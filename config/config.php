<?php
declare(strict_types=1);

/**
 * Application Configuration
 * Update these values for your cPanel / Shared Hosting environment.
 */
return [
    'app_name' => 'Kabyankur Recitation Academy',
    'app_name_bn' => 'কাব্যাঙ্কুর আবৃত্তি একাডেমি',
    'app_env' => 'production', // 'local' or 'production'
    'base_url' => '', // Leave empty for auto-detection, or set e.g. 'https://kabyankur.com'
    'timezone' => 'Asia/Kolkata',

    'db' => [
        'host' => 'localhost',
        'port' => '3306',
        'name' => 'skaby546_kabyankur',
        'user' => 'skaby546_kabyankur_admin',
        'pass' => 'P@$$word@123',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],

    'mail' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => '',
        'password' => '',
        'from_email' => 'noreply@kabyankur.com',
        'from_name' => 'Kabyankur Recitation Academy',
    ],

    'google' => [
        'client_id' => '',
        'client_secret' => '',
        'redirect_uri' => '',
    ],

    'payment' => [
        'gateway' => 'cashfree', // 'cashfree'
        'app_id' => '',        // Cashfree App ID / Client ID
        'secret_key' => '',    // Cashfree Secret Key
        'env' => 'sandbox',    // 'sandbox' or 'production'
        'webhook_secret' => '',
        'currency' => 'INR',
    ],
];
