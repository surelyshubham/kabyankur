<?php
declare(strict_types=1);

/**
 * Tongue Twisters & Student Voice Recording / Scoring Model
 */
class TongueTwister
{
    public static function getAllAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT tt.*, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en
                FROM tongue_twisters tt
                LEFT JOIN batches b ON tt.batch_id = b.id
                ORDER BY tt.id DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function getForStudent(?int $batchId, int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT tt.*, b.name_bn AS batch_name_bn
             FROM tongue_twisters tt
             LEFT JOIN batches b ON tt.batch_id = b.id
             WHERE tt.is_published = 1
               AND (tt.batch_id IS NULL OR tt.batch_id = :bid)
             ORDER BY tt.id DESC'
        );
        $stmt->execute(['bid' => $batchId ?? 0]);
        $items = $stmt->fetchAll();

        // Attach latest submission per tongue twister for this student
        $subStmt = $pdo->prepare(
            'SELECT * FROM tongue_twister_submissions WHERE student_id = :sid ORDER BY id DESC'
        );
        $subStmt->execute(['sid' => $studentPk]);
        $subs = [];
        foreach ($subStmt->fetchAll() as $row) {
            $ttId = (int)$row['tongue_twister_id'];
            if (!isset($subs[$ttId])) {
                $subs[$ttId] = $row;
            }
        }

        foreach ($items as &$it) {
            $it['latest_submission'] = $subs[(int)$it['id']] ?? null;
        }
        return $items;
    }

    public static function getSubmissionsAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT sub.*, tt.title_bn, tt.title_en, tt.language,
                       s.student_id AS student_code, s.name_bn, s.name_en, b.name_bn AS batch_name_bn
                FROM tongue_twister_submissions sub
                INNER JOIN tongue_twisters tt ON sub.tongue_twister_id = tt.id
                INNER JOIN students s ON sub.student_id = s.id
                LEFT JOIN batches b ON s.batch_id = b.id
                ORDER BY FIELD(sub.status, "submitted", "reviewed"), sub.submitted_at DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO tongue_twisters (batch_id, language, title_bn, title_en, text_bn, text_en, tutor_audio_path, is_published)
             VALUES (:bid, :lang, :tbn, :ten, :txbn, :txen, :apath, 1)'
        );
        $stmt->execute([
            'bid' => !empty($data['batch_id']) ? (int)$data['batch_id'] : null,
            'lang' => $data['language'] ?? 'bn',
            'tbn' => $data['title_bn'],
            'ten' => $data['title_en'] ?: null,
            'txbn' => $data['text_bn'] ?: null,
            'txen' => $data['text_en'] ?: null,
            'apath' => $data['tutor_audio_path'] ?: null,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function saveSubmission(int $ttId, int $studentPk, string $audioPath): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO tongue_twister_submissions (tongue_twister_id, student_id, audio_path, status)
             VALUES (:ttid, :sid, :apath, 'submitted')"
        );
        $stmt->execute(['ttid' => $ttId, 'sid' => $studentPk, 'apath' => $audioPath]);
        return (int)$pdo->lastInsertId();
    }

    public static function scoreSubmission(int $subId, float $score, float $maxScore, string $feedback): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "UPDATE tongue_twister_submissions
             SET score = :sc, max_score = :msc, tutor_feedback = :fb, status = 'reviewed', reviewed_at = NOW()
             WHERE id = :id"
        );
        $stmt->execute(['sc' => $score, 'msc' => $maxScore, 'fb' => $feedback, 'id' => $subId]);

        // Credit monthly points to student account ledger
        $subRow = $pdo->prepare('SELECT student_id FROM tongue_twister_submissions WHERE id = ? LIMIT 1');
        $subRow->execute([$subId]);
        $studentId = (int)$subRow->fetchColumn();
        if ($studentId > 0) {
            $m = (int)date('n');
            $y = (int)date('Y');
            $ledger = $pdo->prepare(
                'INSERT INTO tongue_twister_points_ledger (student_id, submission_id, points_month, points_year, points, reason)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE points = VALUES(points), points_month = VALUES(points_month), points_year = VALUES(points_year), reason = VALUES(reason)'
            );
            $ledger->execute([$studentId, $subId, $m, $y, $score, 'Tongue twister practice score']);
        }
    }

    public static function getStudentMonthlyPoints(int $studentPk, ?int $month = null, ?int $year = null): array
    {
        $pdo = Database::getInstance()->getConnection();
        $m = $month ?? (int)date('n');
        $y = $year ?? (int)date('Y');

        $stmtM = $pdo->prepare('SELECT COALESCE(SUM(points), 0) FROM tongue_twister_points_ledger WHERE student_id = ? AND points_month = ? AND points_year = ?');
        $stmtM->execute([$studentPk, $m, $y]);
        $monthly = (float)$stmtM->fetchColumn();

        $stmtT = $pdo->prepare('SELECT COALESCE(SUM(points), 0) FROM tongue_twister_points_ledger WHERE student_id = ?');
        $stmtT->execute([$studentPk]);
        $total = (float)$stmtT->fetchColumn();

        return [
            'monthly_points' => $monthly,
            'total_points' => $total,
        ];
    }

    public static function uploadAudio(array $file, string $subFolder = 'tutor'): ?string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if (($file['size'] ?? 0) > 10 * 1024 * 1024) {
            throw new RuntimeException('Audio file exceeds 10MB limit.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'audio/mpeg' => 'mp3',
            'audio/mp3' => 'mp3',
            'audio/wav' => 'wav',
            'audio/x-wav' => 'wav',
            'audio/ogg' => 'ogg',
            'audio/webm' => 'webm',
            'video/webm' => 'webm', // Chrome MediaRecorder sometimes tags audio-only webm as video/webm
            'audio/mp4' => 'm4a',
            'audio/x-m4a' => 'm4a',
        ];
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Unsupported audio format (' . $mime . '). Use MP3, WAV, OGG, M4A, or WEBM.');
        }

        $dir = UPLOADS_PATH . '/tongue_twisters/' . $subFolder;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $subFolder . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            throw new RuntimeException('Failed to save audio file.');
        }

        return 'uploads/tongue_twisters/' . $subFolder . '/' . $filename;
    }
}
