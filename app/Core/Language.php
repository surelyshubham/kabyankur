<?php
declare(strict_types=1);

/**
 * Bilingual Language Engine (Bangla default + English toggle with automatic Bangla fallback)
 */
class Language
{
    private static string $current = DEFAULT_LANG;
    private static array $bn = [];
    private static array $en = [];
    private static bool $loaded = false;

    public static function init(): void
    {
        if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
            $_SESSION['lang'] = $_GET['lang'];
        }

        $lang = $_SESSION['lang'] ?? DEFAULT_LANG;
        self::$current = in_array($lang, SUPPORTED_LANGS, true) ? $lang : DEFAULT_LANG;

        if (!self::$loaded) {
            self::$bn = require LANG_PATH . '/bn.php';
            self::$en = require LANG_PATH . '/en.php';
            self::$loaded = true;
        }
    }

    public static function current(): string
    {
        return self::$current;
    }

    public static function set(string $lang): void
    {
        if (in_array($lang, SUPPORTED_LANGS, true)) {
            self::$current = $lang;
            $_SESSION['lang'] = $lang;
        }
    }

    /**
     * Translate a UI key; falls back to Bangla if English translation is missing or empty.
     */
    public static function get(string $key, string $default = ''): string
    {
        if (!self::$loaded) {
            self::init();
        }

        if (self::$current === 'en' && !empty(self::$en[$key])) {
            return self::$en[$key];
        }

        if (!empty(self::$bn[$key])) {
            return self::$bn[$key];
        }

        return $default !== '' ? $default : $key;
    }

    /**
     * Pick localized DB field (e.g., title_bn / title_en) with automatic Bangla fallback.
     */
    public static function field(array $row, string $baseKey): string
    {
        $bnVal = (string)($row[$baseKey . '_bn'] ?? '');
        if (self::$current === 'en') {
            $enVal = trim((string)($row[$baseKey . '_en'] ?? ''));
            return $enVal !== '' ? $enVal : $bnVal;
        }
        return $bnVal;
    }
}
