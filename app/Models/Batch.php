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
}
