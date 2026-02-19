<?php
// core/Lang.php

class Lang {
    private static array  $strings  = [];
    private static string $locale   = 'en';
    private static array  $supported = ['en', 'ar'];   // extend as needed

    // ── Boot ─────────────────────────────────────────────────────────────────
    public static function load(string $locale = 'en'): void {
        $locale = in_array($locale, self::$supported) ? $locale : 'en';
        self::$locale = $locale;

        $file = CONFIG_PATH . '/lang/' . $locale . '.php';
        if (!file_exists($file)) {
            $file = CONFIG_PATH . '/lang/en.php';   // fallback
        }
        self::$strings = require $file;

        // Set text direction
        define('LANG_DIR', $locale === 'ar' ? 'rtl' : 'ltr');
        define('LANG',     $locale);
    }

    // ── Translate ────────────────────────────────────────────────────────────
    public static function get(string $key, array $replace = []): string {
        $string = self::$strings[$key] ?? $key;
        foreach ($replace as $search => $value) {
            $string = str_replace(':' . $search, $value, $string);
        }
        return $string;
    }

    public static function locale(): string {
        return self::$locale;
    }

    public static function supported(): array {
        return self::$supported;
    }
}

// ── Global shorthand ─────────────────────────────────────────────────────────
function __(string $key, array $replace = []): string {
    return Lang::get($key, $replace);
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
