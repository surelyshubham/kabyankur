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
require_once APP_PATH . '/Models/CmsContent.php';

$pdo = Database::getInstance()->getConnection();
$month = (int)date('n');
$year = (int)date('Y');
$day = (int)date('j');

// 1. Ensure every active student has a monthly invoice record
$students = $pdo->query("SELECT s.id, s.email, s.name_en, COALESCE(c.monthly_fee, 800) AS fee FROM students s INNER JOIN users u ON s.user_id = u.id LEFT JOIN courses c ON s.course_id = c.id WHERE u.status = 'active'")->fetchAll();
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

// 4. Birthday Email Alerts to Tutor/Admin (48h prior, 24h prior, and Same Day)
$tutorEmail = CmsContent::getSetting('contact_email', 'admin@kabyankur.com');
$bdayWindows = [
    0 => 'Today is Birthday! 🎂',
    1 => '24 Hours Prior Reminder: Birthday Tomorrow 🎂',
    2 => '48 Hours Prior Reminder: Birthday in 2 Days 🎂',
];

$bdayStmt = $pdo->prepare(
    "SELECT s.student_id, s.name_bn, s.name_en, s.dob, s.phone_whatsapp, s.email
     FROM students s
     INNER JOIN users u ON s.user_id = u.id
     WHERE u.status = 'active' AND s.dob IS NOT NULL
       AND DATE_FORMAT(s.dob, '%m-%d') = DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL :days DAY), '%m-%d')"
);

foreach ($bdayWindows as $daysAhead => $label) {
    $bdayStmt->execute(['days' => $daysAhead]);
    foreach ($bdayStmt->fetchAll() as $b) {
        $subject = "[Kabyankur Birthday] {$label} — {$b['name_en']} ({$b['student_id']})";
        $body = "<h3>{$label}</h3>"
              . "<p><strong>Student:</strong> {$b['name_bn']} ({$b['name_en']})</p>"
              . "<p><strong>Student ID:</strong> {$b['student_id']}</p>"
              . "<p><strong>Date of Birth:</strong> {$b['dob']}</p>"
              . "<p><strong>WhatsApp:</strong> {$b['phone_whatsapp']} | <strong>Email:</strong> {$b['email']}</p>";
        MailService::send($tutorEmail, $subject, $body);
    }
}

// 5. Rule 11: Break / Absence & >2 Months Registration Cancellation Enforcement
$unpaidCountsStmt = $pdo->query(
    "SELECT s.id AS student_pk, s.user_id, s.student_id, s.name_bn, s.name_en, s.email,
            SUM(CASE WHEN fi.status IN ('unpaid', 'overdue') THEN 1 ELSE 0 END) AS unpaid_months
     FROM students s
     INNER JOIN users u ON s.user_id = u.id
     LEFT JOIN fee_invoices fi ON fi.student_id = s.id AND fi.invoice_type = 'monthly'
     WHERE u.status = 'active'
     GROUP BY s.id, s.user_id, s.student_id, s.name_bn, s.name_en, s.email"
);
foreach ($unpaidCountsStmt->fetchAll() as $row) {
    $unpaidMonths = (int)$row['unpaid_months'];
    $pdo->prepare('UPDATE students SET break_months = ? WHERE id = ?')->execute([$unpaidMonths, (int)$row['student_pk']]);
    if ($unpaidMonths >= 3) {
        $pdo->prepare("UPDATE users SET status = 'cancelled' WHERE id = ?")->execute([(int)$row['user_id']]);
        $pdo->prepare('UPDATE students SET re_registration_required = 1 WHERE id = ?')->execute([(int)$row['student_pk']]);
        MailService::send(
            $row['email'],
            'Kabyankur Registration Cancelled (2+ Months Absence)',
            '<p>Dear ' . htmlspecialchars($row['name_bn']) . ',</p><p>Per Academy Rule 11, absence/unpaid fees for over 2 months cancels your active registration. To rejoin, please contact Admin for re-registration (half registration fee + current monthly fee).</p>'
        );
    }
}

echo "Kabyankur daily cron completed at " . date('c') . PHP_EOL;
