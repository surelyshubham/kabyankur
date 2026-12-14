<?php
declare(strict_types=1);

/**
 * Event-Wise & Academy Photo Gallery Model
 */
class Gallery
{
    public static function getPublic(?int $eventId = null): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT g.*, e.title_bn AS event_title_bn, e.title_en AS event_title_en, e.slug AS event_slug
                FROM gallery_items g
                LEFT JOIN events e ON g.event_id = e.id
                WHERE g.is_published = 1';
        $params = [];
        if ($eventId !== null && $eventId > 0) {
            $sql .= ' AND g.event_id = ?';
            $params[] = $eventId;
        }
        $sql .= ' ORDER BY g.sort_order ASC, g.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getForEvent(int $eventId): array
    {
        return self::getPublic($eventId);
    }

    public static function getAllAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query(
            'SELECT g.*, e.title_bn AS event_title_bn, e.title_en AS event_title_en
             FROM gallery_items g
             LEFT JOIN events e ON g.event_id = e.id
             ORDER BY g.id DESC'
        )->fetchAll();
    }

    public static function getEventsWithPhotos(): array
    {
        $pdo = Database::getInstance()->getConnection();
        return $pdo->query(
            'SELECT DISTINCT e.id, e.slug, e.title_bn, e.title_en, e.start_datetime
             FROM events e
             INNER JOIN gallery_items g ON g.event_id = e.id AND g.is_published = 1
             ORDER BY e.start_datetime DESC'
        )->fetchAll();
    }

    public static function uploadPhotos(?array $files, ?int $eventId, string $titleBn, string $titleEn): int
    {
        if (!$files || empty($files['name'])) {
            return 0;
        }
        $names = is_array($files['name']) ? $files['name'] : [$files['name']];
        $tmps = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
        $errs = is_array($files['error']) ? $files['error'] : [$files['error']];

        $dir = PUBLIC_PATH . '/uploads/gallery';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO gallery_items (event_id, title_bn, title_en, image_url, is_published) VALUES (?, ?, ?, ?, 1)'
        );
        $count = 0;
        foreach ($names as $i => $origName) {
            if (($errs[$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $ext = strtolower(pathinfo((string)$origName, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }
            $filename = 'gal_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($tmps[$i], $dir . '/' . $filename)) {
                $stmt->execute([
                    $eventId ?: null,
                    $titleBn ?: null,
                    $titleEn ?: null,
                    base_url('uploads/gallery/' . $filename),
                ]);
                $count++;
            }
        }
        return $count;
    }

    public static function addUrl(?int $eventId, string $titleBn, string $titleEn, string $url): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO gallery_items (event_id, title_bn, title_en, image_url, is_published) VALUES (?, ?, ?, ?, 1)'
        );
        $stmt->execute([$eventId ?: null, $titleBn ?: null, $titleEn ?: null, $url]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::getInstance()->getConnection();
        $pdo->prepare('DELETE FROM gallery_items WHERE id = ?')->execute([$id]);
    }
}
