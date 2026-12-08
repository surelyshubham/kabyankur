<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/TongueTwister.php';
require_once APP_PATH . '/Models/Batch.php';
require_once APP_PATH . '/Models/Student.php';

/**
 * Tongue Twisters Practice & Voice Scoring Controller
 */
class TongueTwisterController extends Controller
{
    public function studentIndex(): void
    {
        Auth::requireRole('student');
        $student = Student::findByUserId(Auth::id());
        $items = TongueTwister::getForStudent(
            $student['batch_id'] ? (int)$student['batch_id'] : null,
            (int)$student['id']
        );

        $this->view('student/tongue_twisters', [
            'pageTitle' => Language::current() === 'en' ? 'Tongue Twisters Practice' : 'জিভের ব্যায়াম (Tongue Twisters)',
            'student' => $student,
            'items' => $items,
        ], 'student');
    }

    public function studentSubmit(): void
    {
        Auth::requireRole('student');
        if (!verify_csrf()) {
            $this->json(['ok' => false, 'error' => __('csrf_error')], 403);
        }

        $student = Student::findByUserId(Auth::id());
        $ttId = (int)($_POST['tongue_twister_id'] ?? 0);

        try {
            $audioPath = TongueTwister::uploadAudio($_FILES['audio'] ?? [], 'submissions');
            if (!$audioPath || $ttId <= 0) {
                $this->json(['ok' => false, 'error' => 'Missing recording or tongue twister ID.'], 400);
            }
            TongueTwister::saveSubmission($ttId, (int)$student['id'], $audioPath);
            $this->json(['ok' => true]);
        } catch (Throwable $e) {
            $this->json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/tongue_twisters', [
            'pageTitle' => Language::current() === 'en' ? 'Tongue Twisters & Voice Scoring' : 'টাং টুইস্টার ও ভয়েস স্কোরিং',
            'items' => TongueTwister::getAllAdmin(),
            'submissions' => TongueTwister::getSubmissionsAdmin(),
            'batches' => Batch::getAllBatches(),
        ], 'admin');
    }

    public function adminStore(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/tongue-twisters'));
        }

        try {
            $audioPath = !empty($_FILES['tutor_audio']['tmp_name'])
                ? TongueTwister::uploadAudio($_FILES['tutor_audio'], 'tutor')
                : null;

            TongueTwister::create([
                'batch_id' => $_POST['batch_id'] ?: null,
                'language' => sanitize($_POST['language'] ?? 'bn'),
                'title_bn' => sanitize($_POST['title_bn'] ?? ''),
                'title_en' => sanitize($_POST['title_en'] ?? ''),
                'text_bn' => trim((string)($_POST['text_bn'] ?? '')),
                'text_en' => trim((string)($_POST['text_en'] ?? '')),
                'tutor_audio_path' => $audioPath,
            ]);
            flash('success', Language::current() === 'en' ? 'Tongue twister published!' : 'টাং টুইস্টার প্রকাশিত হয়েছে!');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect(base_url('admin/tongue-twisters'));
    }

    public function adminScore(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/tongue-twisters'));
        }

        TongueTwister::scoreSubmission(
            (int)$_POST['submission_id'],
            (float)$_POST['score'],
            (float)($_POST['max_score'] ?? 10),
            sanitize($_POST['tutor_feedback'] ?? '')
        );

        flash('success', Language::current() === 'en' ? 'Score & feedback saved!' : 'স্কোর ও মন্তব্য সংরক্ষিত হয়েছে!');
        $this->redirect(base_url('admin/tongue-twisters'));
    }
}
