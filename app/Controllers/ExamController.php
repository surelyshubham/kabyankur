<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Exam.php';
require_once APP_PATH . '/Models/Certificate.php';
require_once APP_PATH . '/Models/Student.php';

/**
 * Biannual Exams & Results Controller
 */
class ExamController extends Controller
{
    public function studentExams(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());

        $this->view('student/exams/index', [
            'pageTitle' => Language::current() === 'en' ? 'Biannual Exam Forms' : 'পরীক্ষার ফর্ম (ষান্মাসিক ও বার্ষিক)',
            'student' => $student,
            'exams' => Exam::getActiveExamsForStudent(),
            'registrations' => Exam::getStudentRegistrations((int)$student['id']),
        ], 'student');
    }

    public function studentRegisterExam(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('student/exams'));
        }

        $student = Student::findByUserId(Auth::id());
        Exam::registerStudent(
            (int)$_POST['exam_id'],
            (int)$student['id'],
            sanitize($_POST['pieces_to_recite'] ?? ''),
            sanitize($_POST['level_name'] ?? ''),
            (float)($_POST['exam_fee'] ?? 0)
        );

        flash('success', Language::current() === 'en' ? 'Exam registration submitted!' : 'পরীক্ষার ফর্ম সফলভাবে জমা হয়েছে!');
        $this->redirect(base_url('student/exams'));
    }

    public function studentResults(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $this->view('student/results', [
            'pageTitle' => Language::current() === 'en' ? 'Exam Results' : 'পরীক্ষার ফলাফল',
            'student' => $student,
            'results' => Exam::getStudentResults((int)$student['id']),
        ], 'student');
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $pdo = Database::getInstance()->getConnection();
        $students = $pdo->query('SELECT id, student_id, name_bn, name_en FROM students ORDER BY id DESC')->fetchAll();

        $this->view('admin/exams/index', [
            'pageTitle' => Language::current() === 'en' ? 'Exams & Results Manager' : 'পরীক্ষা ও ফলাফল ব্যবস্থাপনা',
            'exams' => Exam::getAllExams(),
            'students' => $students,
        ], 'admin');
    }

    public function adminCreateExam(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/exams'));
        }

        Exam::createExam([
            'academic_year' => (int)($_POST['academic_year'] ?? date('Y')),
            'exam_cycle' => sanitize($_POST['exam_cycle'] ?? 'term_1'),
            'title_bn' => sanitize($_POST['title_bn'] ?? ''),
            'title_en' => sanitize($_POST['title_en'] ?? ''),
            'eligible_batch_ids' => sanitize($_POST['eligible_batch_ids'] ?? ''),
            'start_date' => sanitize($_POST['start_date']),
            'end_date' => sanitize($_POST['end_date']),
            'registration_deadline' => sanitize($_POST['registration_deadline']),
            'exam_fee' => (float)($_POST['exam_fee'] ?? 0),
        ]);

        flash('success', Language::current() === 'en' ? 'Exam cycle created.' : 'নতুন পরীক্ষা চক্র তৈরি হয়েছে।');
        $this->redirect(base_url('admin/exams'));
    }

    public function adminSaveResult(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/exams'));
        }

        $examId = (int)$_POST['exam_id'];
        $studentPk = (int)$_POST['student_id'];
        $passStatus = sanitize($_POST['pass_status'] ?? 'pass');
        $isPublished = isset($_POST['is_published']);

        Exam::saveResult([
            'exam_id' => $examId,
            'student_id' => $studentPk,
            'marks_obtained' => (float)$_POST['marks_obtained'],
            'max_marks' => (float)($_POST['max_marks'] ?? 100),
            'grade' => sanitize($_POST['grade'] ?? 'A'),
            'pass_status' => $passStatus,
            'remarks_bn' => sanitize($_POST['remarks_bn'] ?? ''),
            'remarks_en' => sanitize($_POST['remarks_en'] ?? ''),
            'is_published' => $isPublished,
        ]);

        if ($isPublished && in_array($passStatus, ['pass', 'distinction'], true) && isset($_POST['auto_certificate'])) {
            Certificate::issueAutoCertificate($studentPk, $examId, 'আবৃত্তি মূল্যায়ন সনদপত্র', 'Recitation Assessment Certificate');
        }

        flash('success', Language::current() === 'en' ? 'Result saved.' : 'ফলাফল সংরক্ষিত হয়েছে।');
        $this->redirect(base_url('admin/exams'));
    }
}
