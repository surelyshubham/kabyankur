<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/FeeInvoice.php';
require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Services/PdfService.php';
require_once APP_PATH . '/Helpers/FeeGate.php';

/**
 * Fee Payments, Ledger & Bangla PDF Invoices Controller
 */
class FeeController extends Controller
{
    public function studentIndex(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());

        $pdo = Database::getInstance()->getConnection();
        $feeAmt = 800.00;
        if (!empty($student['course_id'])) {
            $cStmt = $pdo->prepare('SELECT monthly_fee FROM courses WHERE id = :cid LIMIT 1');
            $cStmt->execute(['cid' => (int)$student['course_id']]);
            $feeAmt = (float)($cStmt->fetchColumn() ?: 800.00);
        }

        $currentInv = FeeInvoice::getOrCreateCurrentMonthInvoice((int)$student['id'], $feeAmt);
        $ledger = FeeInvoice::getStudentLedger((int)$student['id']);

        $this->view('student/fees', [
            'pageTitle' => Language::current() === 'en' ? 'Fee Payments & Invoices' : 'মাসিক ফি ও রসিদ',
            'student' => $student,
            'currentInv' => $currentInv,
            'ledger' => $ledger,
            'feeInfo' => FeeGate::getCurrentMonthStatus((int)$student['id']),
        ], 'student');
    }

    public function studentPay(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/fees'));
        }

        $student = Student::findByUserId(Auth::id());
        $month = (int)($_POST['billing_month'] ?? date('n'));
        $year = (int)($_POST['billing_year'] ?? date('Y'));
        $amount = (float)($_POST['amount'] ?? 800);
        $ref = sanitize($_POST['transaction_ref'] ?? ('ONLINE-' . strtoupper(bin2hex(random_bytes(4)))));

        FeeInvoice::markPaid((int)$student['id'], $month, $year, $amount, 'online_gateway', $ref, 'Student portal payment');
        flash('success', Language::current() === 'en' ? 'Payment recorded! Your Google Meet class link is unlocked.' : 'পেমেন্ট সম্পন্ন হয়েছে! আপনার গুগল মিট ক্লাস লিংক সক্রিয় হয়েছে।');
        $this->redirect(base_url('student/fees'));
    }

    public function downloadInvoice(string $id): void
    {
        Auth::requireRole(Auth::role() === 'admin' ? 'admin' : 'student');
        $inv = FeeInvoice::findById((int)$id);
        if (!$inv) {
            http_response_code(404);
            exit('Invoice not found');
        }

        if (Auth::role() === 'student') {
            $student = Student::findByUserId(Auth::id());
            if ((int)$inv['student_id'] !== (int)$student['id']) {
                http_response_code(403);
                exit('Access denied');
            }
        }

        ob_start();
        require VIEWS_PATH . '/pdf/invoice.php';
        $html = ob_get_clean();

        PdfService::renderHtmlToPdfOrBrowser($html, $inv['invoice_no'] . '.pdf', 'P');
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $month = (int)($_GET['month'] ?? date('n'));
        $year = (int)($_GET['year'] ?? date('Y'));

        $this->view('admin/fees/index', [
            'pageTitle' => Language::current() === 'en' ? 'Fee Tracker & Manual Entry' : 'ফি ট্র্যাকার ও ম্যানুয়াল এন্ট্রি',
            'month' => $month,
            'year' => $year,
            'rows' => FeeInvoice::getAdminTracker($month, $year),
        ], 'admin');
    }

    public function adminManualPay(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/fees'));
        }

        FeeInvoice::markPaid(
            (int)$_POST['student_pk'],
            (int)$_POST['month'],
            (int)$_POST['year'],
            (float)$_POST['amount'],
            sanitize($_POST['payment_method'] ?? 'upi'),
            sanitize($_POST['transaction_ref'] ?? ''),
            sanitize($_POST['note'] ?? 'Offline entry by tutor')
        );

        flash('success', Language::current() === 'en' ? 'Offline payment logged & Meet link restored.' : 'অফলাইন পেমেন্ট সংরক্ষিত হয়েছে এবং ক্লাস লিংক চালু হয়েছে।');
        $this->redirect(base_url('admin/fees?month=' . (int)$_POST['month'] . '&year=' . (int)$_POST['year']));
    }

    public function adminGraceOverride(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/fees'));
        }

        FeeInvoice::grantGraceOverride(
            (int)$_POST['student_pk'],
            (int)$_POST['month'],
            (int)$_POST['year'],
            sanitize($_POST['reason'] ?? 'Single-month tutor grace'),
            Auth::id()
        );

        flash('success', Language::current() === 'en' ? 'Grace override granted for this month.' : 'চলতি মাসের জন্য গ্রেস অ্যাক্সেস প্রদান করা হয়েছে।');
        $this->redirect(base_url('admin/fees?month=' . (int)$_POST['month'] . '&year=' . (int)$_POST['year']));
    }
}
