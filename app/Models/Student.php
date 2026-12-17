<?php
declare(strict_types=1);

/**
 * Unified Student Master Profile Model
 */
class Student
{
    public static function generateStudentId(?int $year = null): string
    {
        $year = $year ?? (int)date('Y');
        $prefix = STUDENT_ID_PREFIX . '-' . $year . '-';

        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT student_id FROM students WHERE student_id LIKE :prefix ORDER BY id DESC LIMIT 1');
        $stmt->execute(['prefix' => $prefix . '%']);
        $last = $stmt->fetchColumn();

        $nextNum = 1;
        if ($last) {
            $parts = explode('-', $last);
            $nextNum = ((int)end($parts)) + 1;
        }

        return $prefix . str_pad((string)$nextNum, 3, '0', STR_PAD_LEFT);
    }

    public static function findByUserId(int $userId): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT s.*, c.title_bn AS course_title_bn, c.title_en AS course_title_en, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en FROM students s LEFT JOIN courses c ON s.course_id = c.id LEFT JOIN batches b ON s.batch_id = b.id WHERE s.user_id = :uid LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function emailExists(string $email): bool
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        return (bool)$stmt->fetchColumn();
    }

    public static function uploadPhoto(array $file): ?string
    {
        if (empty($file['tmp_name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        if (($file['size'] ?? 0) > MAX_PHOTO_SIZE_BYTES) {
            throw new RuntimeException('Photo exceeds maximum 2MB size limit.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Only JPG, PNG, or WEBP photos are allowed.');
        }

        $dir = UPLOADS_PATH . '/photos';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'stu_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $dest = $dir . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Failed to save uploaded photo.');
        }

        return 'uploads/photos/' . $filename;
    }

    public static function createMasterProfile(array $data): array
    {
        $pdo = Database::getInstance()->getConnection();
        $pdo->beginTransaction();

        try {
            $email = strtolower(trim($data['email']));
            $autoApprove = !empty($data['auto_approve']);
            $verifyToken = $autoApprove ? null : bin2hex(random_bytes(32));
            $stmtUser = $pdo->prepare(
                'INSERT INTO users (email, password_hash, role, status, email_verify_token, email_verified_at, admin_approved_at)
                 VALUES (:email, :hash, :role, :status, :vtok, :evat, :aaat)'
            );
            $stmtUser->execute([
                'email' => $email,
                'hash' => password_hash($data['password'], PASSWORD_BCRYPT),
                'role' => 'student',
                'status' => $autoApprove ? 'active' : 'pending',
                'vtok' => $verifyToken,
                'evat' => $autoApprove ? date('Y-m-d H:i:s') : null,
                'aaat' => $autoApprove ? date('Y-m-d H:i:s') : null,
            ]);
            $userId = (int)$pdo->lastInsertId();

            $studentId = self::generateStudentId();
            $icsToken = bin2hex(random_bytes(24));

            $stmtStu = $pdo->prepare(
                'INSERT INTO students (
                    user_id, student_id, name_bn, name_en, photo_url, dob,
                    guardian_name_bn, guardian_name_en, hometown_city, hometown_district,
                    hometown_state, hometown_country, address, phone_whatsapp, email,
                    course_id, batch_id, class_type, ics_feed_token
                ) VALUES (
                    :user_id, :student_id, :name_bn, :name_en, :photo_url, :dob,
                    :guardian_bn, :guardian_en, :city, :district,
                    :state, :country, :address, :whatsapp, :email,
                    :course_id, :batch_id, :class_type, :ics_token
                )'
            );

            $nameEn = trim((string)($data['name_en'] ?? '')) ?: trim((string)($data['name_bn'] ?? 'Student'));
            $nameBn = trim((string)($data['name_bn'] ?? '')) ?: $nameEn;

            $stmtStu->execute([
                'user_id' => $userId,
                'student_id' => $studentId,
                'name_bn' => $nameBn,
                'name_en' => $nameEn,
                'photo_url' => $data['photo_url'] ?? null,
                'dob' => !empty($data['dob']) ? $data['dob'] : null,
                'guardian_bn' => $data['guardian_name'] ?? '',
                'guardian_en' => $data['guardian_name'] ?? '',
                'city' => $data['hometown_city'] ?? '',
                'district' => $data['hometown_district'] ?? '',
                'state' => $data['hometown_state'] ?? '',
                'country' => $data['hometown_country'] ?? 'India',
                'address' => $data['address'] ?? '',
                'whatsapp' => $data['phone_whatsapp'],
                'email' => $email,
                'course_id' => !empty($data['course_id']) ? (int)$data['course_id'] : null,
                'batch_id' => !empty($data['batch_id']) ? (int)$data['batch_id'] : null,
                'class_type' => $data['class_type'] ?? 'group',
                'ics_token' => $icsToken,
            ]);

            $stuPkId = (int)$pdo->lastInsertId();

            if (!empty($data['batch_id'])) {
                $pdo->prepare('UPDATE class_slots SET booked_seats = LEAST(total_seats, booked_seats + 1) WHERE batch_id = ?')
                    ->execute([(int)$data['batch_id']]);
            }

            // Create Complimentary Welcome Kit tracking record
            $stmtKit = $pdo->prepare('INSERT INTO welcome_kits (student_id, tshirt_size, uttoriyo_size, status) VALUES (:sid, :tshirt, :uttoriyo, :status)');
            $stmtKit->execute([
                'sid' => $stuPkId,
                'tshirt' => $data['tshirt_size'] ?? 'M',
                'uttoriyo' => $data['uttoriyo_size'] ?? 'Standard',
                'status' => 'pending',
            ]);

            $pdo->commit();

            return [
                'user_id' => $userId,
                'student_pk' => $stuPkId,
                'student_id' => $studentId,
                'email' => $email,
                'verify_token' => $verifyToken,
            ];
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
