<?php
declare(strict_types=1);

/**
 * Complimentary Welcome Kit (T-Shirt & Uttoriyo) Model
 */
class WelcomeKit
{
    public static function getForStudent(int $studentPk): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM welcome_kits WHERE student_id = :sid LIMIT 1');
        $stmt->execute(['sid' => $studentPk]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getAllAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT wk.*, s.student_id AS student_code, s.name_bn, s.name_en, s.address, s.phone_whatsapp
                FROM welcome_kits wk
                INNER JOIN students s ON wk.student_id = s.id
                ORDER BY wk.updated_at DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function getSizeSummary(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query('SELECT tshirt_size, COUNT(*) AS cnt FROM welcome_kits GROUP BY tshirt_size ORDER BY tshirt_size ASC')->fetchAll();
    }

    public static function updateSizes(int $studentPk, string $tshirt, string $uttoriyo): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('UPDATE welcome_kits SET tshirt_size = :ts, uttoriyo_size = :ut WHERE student_id = :sid');
        $stmt->execute(['ts' => $tshirt, 'ut' => $uttoriyo, 'sid' => $studentPk]);
    }

    public static function updateFulfillment(int $kitId, string $status, string $courier, string $tracking, string $notes, string $trackingUrl = ''): void
    {
        $pdo = Database::getInstance()->getConnection();
        $cleanUrl = ($trackingUrl !== '' && preg_match('#^https?://#i', $trackingUrl)) ? $trackingUrl : null;
        $stmt = $pdo->prepare('UPDATE welcome_kits SET status = :st, courier_name = :cn, tracking_number = :tn, tracking_url = :tu, notes = :nt WHERE id = :id');
        $stmt->execute(['st' => $status, 'cn' => $courier, 'tn' => $tracking, 'tu' => $cleanUrl, 'nt' => $notes, 'id' => $kitId]);
    }
}
