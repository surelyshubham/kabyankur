<?php
declare(strict_types=1);

/**
 * Bilingual CMS Content Model
 */
class CmsContent
{
    public static function getPage(string $pageKey): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT section_key, content_bn, content_en FROM cms_pages WHERE page_key = :page');
        $stmt->execute(['page' => $pageKey]);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['section_key']] = Language::field($row, 'content');
        }
        return $result;
    }

    public static function getSetting(string $key, string $default = ''): string
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = :k LIMIT 1');
        $stmt->execute(['k' => $key]);
        $val = $stmt->fetchColumn();
        return $val !== false && $val !== null ? (string)$val : $default;
    }
}
