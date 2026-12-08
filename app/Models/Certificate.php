<?php
declare(strict_types=1);

/**
 * Hybrid Certificates Vault Model (Auto-Generated + Manual Upload)
 */
class Certificate
{
    public static function generateCertNo(?int $year = null): string
    {
        $year = $year ?? (int)date('Y');
        $prefix = CERTIFICATE_PREFIX . '-' . $year . '-';
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT certificate_no FROM certificates WHERE certificate_no LIKE :p ORDER BY id DESC LIMIT 1');
        $stmt->execute(['p' => $prefix . '%']);
        $last = $stmt->fetchColumn();
        $num = $last ? ((int)substr($last, strrpos($last, '-') + 1)) + 1 : 1;
        return $prefix . str_pad((string)$num, 4, '0', STR_PAD_LEFT);
    }

    public static function issueAutoCertificate(int $studentPk, ?int $examId, string $titleBn, string $titleEn): string
    {
        $pdo = Database::getInstance()->getConnection();
        $certNo = self::generateCertNo();
        $hash = hash('sha256', $certNo . '|' . $studentPk . '|' . microtime(true));

        $stmt = $pdo->prepare(
            "INSERT INTO certificates (certificate_no, student_id, exam_id, title_bn, title_en, cert_type, file_path, verification_hash, issue_date)
             VALUES (:cno, :sid, :eid, :tbn, :ten, 'auto', :fpath, :vhash, CURDATE())"
        );
        $stmt->execute([
            'cno' => $certNo,
            'sid' => $studentPk,
            'eid' => $examId,
            'tbn' => $titleBn,
            'ten' => $titleEn,
            'fpath' => 'auto:' . $certNo,
            'vhash' => $hash,
        ]);
        return $certNo;
    }

    public static function uploadManualCertificate(int $studentPk, string $titleBn, string $titleEn, array $file): string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Please choose a PDF or image certificate file.');
        }
        if (($file['size'] ?? 0) > MAX_CERT_SIZE_BYTES) {
            throw new RuntimeException('Certificate file exceeds 5MB limit.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Only PDF, JPG, or PNG files are allowed.');
        }

        $dir = UPLOADS_PATH . '/certificates';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = 'cert_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            throw new RuntimeException('Failed to save certificate file.');
        }

        $pdo = Database::getInstance()->getConnection();
        $certNo = self::generateCertNo();
        $hash = hash('sha256', $certNo . '|' . $studentPk . '|' . microtime(true));

        $stmt = $pdo->prepare(
            "INSERT INTO certificates (certificate_no, student_id, exam_id, title_bn, title_en, cert_type, file_path, verification_hash, issue_date)
             VALUES (:cno, :sid, NULL, :tbn, :ten, 'manual', :fpath, :vhash, CURDATE())"
        );
        $stmt->execute([
            'cno' => $certNo, 'sid' => $studentPk, 'tbn' => $titleBn, 'ten' => $titleEn ?: $titleBn,
            'fpath' => 'uploads/certificates/' . $filename, 'vhash' => $hash,
        ]);
        return $certNo;
    }

    public static function getForStudent(int $studentPk): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM certificates WHERE student_id = :sid ORDER BY issue_date DESC, id DESC');
        $stmt->execute(['sid' => $studentPk]);
        return $stmt->fetchAll();
    }

    public static function findForVerification(string $certNo): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT c.*, s.student_id AS student_code, s.name_bn, s.name_en, s.guardian_name_bn, s.guardian_name_en,
                    s.hometown_city, s.hometown_state, co.title_bn AS course_title_bn, co.title_en AS course_title_en,
                    er.grade, er.pass_status
             FROM certificates c
             INNER JOIN students s ON c.student_id = s.id
             LEFT JOIN courses co ON s.course_id = co.id
             LEFT JOIN exam_results er ON er.exam_id = c.exam_id AND er.student_id = c.student_id
             WHERE c.certificate_no = :cno LIMIT 1'
        );
        $stmt->execute(['cno' => $certNo]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
