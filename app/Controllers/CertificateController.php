<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Certificate.php';
require_once APP_PATH . '/Models/Student.php';
require_once APP_PATH . '/Services/PdfService.php';

/**
 * Hybrid Certificates Vault & Public QR Verification Controller
 */
class CertificateController extends Controller
{
    public function studentVault(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $this->view('student/certificates', [
            'pageTitle' => Language::current() === 'en' ? 'Certificates Vault' : 'সার্টিফিকেট ভল্ট',
            'student' => $student,
            'certificates' => Certificate::getForStudent((int)$student['id']),
        ], 'student');
    }

    public function download(string $certNo): void
    {
        $cert = Certificate::findForVerification($certNo);
        if (!$cert) {
            http_response_code(404);
            exit('Certificate not found');
        }

        if ($cert['cert_type'] === 'manual') {
            $this->redirect(base_url($cert['file_path']));
        }

        ob_start();
        require VIEWS_PATH . '/pdf/certificate_template.php';
        $html = ob_get_clean();

        PdfService::renderHtmlToPdfOrBrowser($html, $certNo . '.pdf', 'L');
    }

    public function verifyPublic(string $certNo): void
    {
        $cert = Certificate::findForVerification($certNo);
        $this->view('public/verify_certificate', [
            'pageTitle' => 'Verify Certificate ' . $certNo,
            'cert' => $cert,
            'certNo' => $certNo,
        ], 'public');
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $students = $pdo->query('SELECT id, student_id, name_bn, name_en FROM students ORDER BY id DESC')->fetchAll();
        $certs = $pdo->query('SELECT c.*, s.student_id AS student_code, s.name_bn, s.name_en FROM certificates c INNER JOIN students s ON c.student_id = s.id ORDER BY c.id DESC')->fetchAll();

        $this->view('admin/certificates/index', [
            'pageTitle' => Language::current() === 'en' ? 'Hybrid Certificate Engine' : 'সার্টিফিকেট ব্যবস্থাপনা',
            'students' => $students,
            'certificates' => $certs,
        ], 'admin');
    }

    public function adminIssueAuto(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/certificates'));
        }

        $certNo = Certificate::issueAutoCertificate(
            (int)$_POST['student_id'],
            null,
            sanitize($_POST['title_bn'] ?? 'আবৃত্তি কোর্স সমাপনী সনদ'),
            sanitize($_POST['title_en'] ?? 'Certificate of Completion')
        );

        flash('success', 'Generated Certificate: ' . $certNo);
        $this->redirect(base_url('admin/certificates'));
    }

    public function adminUploadManual(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/certificates'));
        }

        try {
            $certNo = Certificate::uploadManualCertificate(
                (int)$_POST['student_id'],
                sanitize($_POST['title_bn'] ?? 'Cultural Board Certificate'),
                sanitize($_POST['title_en'] ?? ''),
                $_FILES['cert_file'] ?? []
            );
            flash('success', 'Uploaded Certificate: ' . $certNo);
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect(base_url('admin/certificates'));
    }
}
