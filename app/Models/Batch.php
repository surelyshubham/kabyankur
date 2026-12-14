<?php
declare(strict_types=1);

/**
 * Courses, Batches & Live Open Slots Model
 */
class Batch
{
    public static function getActiveCourses(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query('SELECT * FROM courses WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
    }

    public static function getHomeCourses(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query('SELECT * FROM courses WHERE is_active = 1 AND show_on_home = 1 ORDER BY id ASC')->fetchAll();
    }

    public static function getOpenSlots(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT cs.*, c.title_bn AS course_title_bn, c.title_en AS course_title_en, c.monthly_fee, c.level_code, c.thumbnail_url, (cs.total_seats - cs.booked_seats) AS remaining_seats
                FROM class_slots cs
                INNER JOIN courses c ON cs.course_id = c.id
                WHERE cs.is_active = 1 AND c.is_active = 1
                ORDER BY cs.id ASC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function getHomeOpenSlots(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT cs.*, c.title_bn AS course_title_bn, c.title_en AS course_title_en, c.monthly_fee, c.level_code, c.thumbnail_url, (cs.total_seats - cs.booked_seats) AS remaining_seats
                FROM class_slots cs
                INNER JOIN courses c ON cs.course_id = c.id
                WHERE cs.is_active = 1 AND cs.show_on_home = 1 AND c.is_active = 1 AND c.show_on_home = 1
                ORDER BY cs.id ASC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function getAllSlotsAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query(
            'SELECT cs.*, c.title_bn AS course_title_bn, c.title_en AS course_title_en, b.name_bn AS batch_name_bn, b.name_en AS batch_name_en
             FROM class_slots cs
             INNER JOIN courses c ON cs.course_id = c.id
             LEFT JOIN batches b ON cs.batch_id = b.id
             ORDER BY cs.id ASC'
        )->fetchAll();
    }

    public static function getAllBatches(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT b.*, c.title_bn AS course_title_bn, c.title_en AS course_title_en,
                (SELECT COUNT(*) FROM students s WHERE s.batch_id = b.id) AS enrolled_count
                FROM batches b
                INNER JOIN courses c ON b.course_id = c.id
                ORDER BY b.id DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function createBatch(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO batches (course_id, name_bn, name_en, batch_type, day_of_week, start_time, end_time, max_students, meet_link, is_active)
                 VALUES (:cid, :nbn, :nen, :btype, :dow, :stime, :etime, :maxs, :meet, 1)'
            );
            $stmt->execute([
                'cid' => (int)$data['course_id'],
                'nbn' => $data['name_bn'],
                'nen' => $data['name_en'] ?: null,
                'btype' => $data['batch_type'],
                'dow' => $data['day_of_week'],
                'stime' => $data['start_time'],
                'etime' => $data['end_time'],
                'maxs' => (int)$data['max_students'],
                'meet' => $data['meet_link'] ?: null,
            ]);
            $batchId = (int)$pdo->lastInsertId();

            if (!empty($data['publish_slot'])) {
                $slotStmt = $pdo->prepare(
                    'INSERT INTO class_slots (batch_id, course_id, day_of_week, start_time, end_time, slot_type, total_seats, booked_seats, is_active)
                     VALUES (:bid, :cid, :dow, :stime, :etime, :stype, :seats, 0, 1)'
                );
                $slotStmt->execute([
                    'bid' => $batchId,
                    'cid' => (int)$data['course_id'],
                    'dow' => $data['day_of_week'],
                    'stime' => $data['start_time'],
                    'etime' => $data['end_time'],
                    'stype' => $data['batch_type'],
                    'seats' => (int)$data['max_students'],
                ]);
            }

            $pdo->commit();
            return $batchId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function assignStudent(int $studentPk, int $batchId): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('UPDATE students SET batch_id = :bid WHERE id = :sid');
        $stmt->execute(['bid' => $batchId, 'sid' => $studentPk]);
    }

    public static function updateCourseMediaAndVisibility(int $courseId, string $thumbUrl, ?array $file, bool $showOnHome): void
    {
        $finalUrl = trim($thumbUrl);
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $dir = PUBLIC_PATH . '/uploads/courses';
                if (!is_dir($dir)) mkdir($dir, 0775, true);
                $fname = 'course_' . $courseId . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $dir . '/' . $fname)) {
                    $finalUrl = base_url('uploads/courses/' . $fname);
                }
            }
        }
        $pdo = Database::getInstance()->getConnection();
        if ($finalUrl !== '') {
            $pdo->prepare('UPDATE courses SET thumbnail_url = ?, show_on_home = ? WHERE id = ?')->execute([$finalUrl, $showOnHome ? 1 : 0, $courseId]);
        } else {
            $pdo->prepare('UPDATE courses SET show_on_home = ? WHERE id = ?')->execute([$showOnHome ? 1 : 0, $courseId]);
        }
    }

    public static function toggleSlotHome(int $slotId): void
    {
        $pdo = Database::getInstance()->getConnection();
        $pdo->prepare('UPDATE class_slots SET show_on_home = 1 - show_on_home WHERE id = ?')->execute([$slotId]);
    }
}
