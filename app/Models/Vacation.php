<?php
declare(strict_types=1);

/**
 * Vacation & Annual Holiday Calendar Model
 */
class Vacation
{
    public static function getAll(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query('SELECT * FROM vacations ORDER BY start_date ASC')->fetchAll();
    }

    public static function isHoliday(string $date): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM vacations WHERE start_date <= :d1 AND end_date >= :d2 LIMIT 1');
        $stmt->execute(['d1' => $date, 'd2' => $date]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO vacations (title_bn, title_en, start_date, end_date, description_bn, description_en)
             VALUES (:tbn, :ten, :sdate, :edate, :dbn, :den)'
        );
        $stmt->execute([
            'tbn' => $data['title_bn'],
            'ten' => $data['title_en'] ?: null,
            'sdate' => $data['start_date'],
            'edate' => $data['end_date'],
            'dbn' => $data['description_bn'] ?: null,
            'den' => $data['description_en'] ?: null,
        ]);

        // Auto-mark coinciding scheduled sessions as 'holiday'
        $upd = $pdo->prepare(
            "UPDATE class_sessions SET status = 'holiday', reason_bn = :rbn, reason_en = :ren
             WHERE session_date BETWEEN :sdate AND :edate AND status = 'scheduled'"
        );
        $upd->execute([
            'rbn' => $data['title_bn'],
            'ren' => $data['title_en'] ?: $data['title_bn'],
            'sdate' => $data['start_date'],
            'edate' => $data['end_date'],
        ]);

        return (int)$pdo->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('DELETE FROM vacations WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
