<?php
declare(strict_types=1);

/**
 * Digital Library Model (YouTube, Google Drive Audio, Poem Lyrics, Drive PDFs)
 */
class LibraryItem
{
    public static function getForStudent(?int $courseId, ?int $batchId): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM digital_library
             WHERE is_published = 1
               AND (course_id IS NULL OR course_id = :cid)
               AND (batch_id IS NULL OR batch_id = :bid)
             ORDER BY created_at DESC'
        );
        $stmt->execute(['cid' => $courseId ?? 0, 'bid' => $batchId ?? 0]);
        return $stmt->fetchAll();
    }

    public static function getAllAdmin(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $sql = 'SELECT dl.*, c.title_bn AS course_title_bn, b.name_bn AS batch_name_bn
                FROM digital_library dl
                LEFT JOIN courses c ON dl.course_id = c.id
                LEFT JOIN batches b ON dl.batch_id = b.id
                ORDER BY dl.id DESC';
        return $pdo->query($sql)->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO digital_library (course_id, batch_id, title_bn, title_en, media_type, media_url, lyrics_bn, lyrics_en, is_published)
             VALUES (:cid, :bid, :tbn, :ten, :mtype, :murl, :lbn, :len, :pub)'
        );
        $stmt->execute([
            'cid' => !empty($data['course_id']) ? (int)$data['course_id'] : null,
            'bid' => !empty($data['batch_id']) ? (int)$data['batch_id'] : null,
            'tbn' => $data['title_bn'],
            'ten' => $data['title_en'] ?: null,
            'mtype' => $data['media_type'],
            'murl' => $data['media_url'] ?: null,
            'lbn' => $data['lyrics_bn'] ?: null,
            'len' => $data['lyrics_en'] ?: null,
            'pub' => !empty($data['is_published']) ? 1 : 0,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function togglePublish(int $id): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('UPDATE digital_library SET is_published = 1 - is_published WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function extractYoutubeId(string $url): string
    {
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }
        return $url;
    }

    public static function extractDriveId(string $url): string
    {
        if (preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $url, $m)) {
            return $m[1];
        }
        if (preg_match('/[?&]id=([a-zA-Z0-9_-]+)/', $url, $m)) {
            return $m[1];
        }
        return $url;
    }
}
