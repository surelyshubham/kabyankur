<?php
declare(strict_types=1);

/**
 * Targeted Announcements & Google Meet Link Model
 */
class Announcement
{
    public static function getForStudent(?int $courseId, ?int $batchId): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            "SELECT * FROM announcements
             WHERE target_type = 'all'
                OR (target_type = 'course' AND target_id = :cid)
                OR (target_type = 'batch' AND target_id = :bid)
             ORDER BY is_highlighted DESC, created_at DESC
             LIMIT 30"
        );
        $stmt->execute([
            'cid' => $courseId ?? 0,
            'bid' => $batchId ?? 0,
        ]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO announcements (target_type, target_id, title_bn, title_en, content_bn, content_en, meet_link, is_highlighted)
             VALUES (:tt, :tid, :tbn, :ten, :cbn, :cen, :meet, :hl)'
        );
        $stmt->execute([
            'tt' => $data['target_type'] ?? 'all',
            'tid' => !empty($data['target_id']) ? (int)$data['target_id'] : null,
            'tbn' => $data['title_bn'],
            'ten' => $data['title_en'] ?: null,
            'cbn' => $data['content_bn'],
            'cen' => $data['content_en'] ?: null,
            'meet' => $data['meet_link'] ?: null,
            'hl' => !empty($data['is_highlighted']) ? 1 : 0,
        ]);
        return (int)$pdo->lastInsertId();
    }
}
