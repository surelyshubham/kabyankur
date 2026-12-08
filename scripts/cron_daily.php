<?php
declare(strict_types=1);

/**
 * Daily Shared Hosting Cron Job
 * cPanel Cron Command: /usr/local/bin/php -q /home/USER/public_html/scripts/cron_daily.php
 */
require_once dirname(__DIR__) . '/config/constants.php';
$config = require CONFIG_PATH . '/config.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Kolkata');

require_once CONFIG_PATH . '/database.php';
require_once APP_PATH . '/Services/MailService.php';
require_once APP_PATH . '/Models/FeeInvoice.php';

$pdo = Database::getInstance()->getConnection();
$month = (int)date('n');
$year = (int)date('Y');
$day = (int)date('j');

// 1. Ensure every active student has a monthly invoice record
$students = $pdo->query("SELECT s.id, s.email, s.name_en, COALESCE(c.monthly_fee, 800) AS fee FROM students s LEFT JOIN courses c ON s.course_id = c.id")->fetchAll();
foreach ($students as $stu) {
    FeeInvoice::getOrCreateCurrentMonthInvoice((int)$stu['id'], (float)$stu['fee']);
}

// 2. Flag unpaid invoices as 'overdue' on the 16th+ of the month
if ($day > FEE_GATE_CUTOFF_DAY) {
    $stmt = $pdo->prepare("UPDATE fee_invoices SET status = 'overdue' WHERE billing_month = :m AND billing_year = :y AND status = 'unpaid'");
    $stmt->execute(['m' => $month, 'y' => $year]);
}

// 3. Send payment reminder on the 14th of the month to unpaid students
if ($day === 14) {
    $unpaidStmt = $pdo->prepare(
        "SELECT s.email, s.name_bn, fi.amount FROM fee_invoices fi
         INNER JOIN students s ON fi.student_id = s.id
         WHERE fi.billing_month = :m AND fi.billing_year = :y AND fi.status != 'paid'"
    );
    $unpaidStmt->execute(['m' => $month, 'y' => $year]);
    foreach ($unpaidStmt->fetchAll() as $row) {
        MailService::send(
            $row['email'],
            'Kabyankur Fee Reminder (Due by 15th)',
            '<p>Dear ' . htmlspecialchars($row['name_bn']) . ',</p><p>Your monthly fee of ₹' . $row['amount'] . ' is due by the 15th to keep your Google Meet class link active.</p>'
        );
    }
}

echo "Kabyankur daily cron completed at " . date('c') . PHP_EOL;
