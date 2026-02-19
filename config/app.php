<?php
// config/app.php — Load .env and expose constants

function loadEnv(string $path): void {
    if (!file_exists($path)) {
        throw new RuntimeException(".env file not found at: $path");
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if (!array_key_exists($key, $_ENV)) {
            putenv("$key=$value");
            $_ENV[$key]    = $value;
            $_SERVER[$key] = $value;
        }
    }
}

loadEnv(dirname(__DIR__) . '/.env');

// Helper: read env with fallback
function env(string $key, mixed $default = null): mixed {
    $val = $_ENV[$key] ?? getenv($key);
    return ($val === false || $val === '') ? $default : $val;
}

// ── Application constants ────────────────────────────────────────────────────
define('APP_NAME',    env('APP_NAME', 'GradeManager'));
define('APP_URL',     env('APP_URL',  'http://localhost/grademanager/public'));
define('APP_ENV',     env('APP_ENV',  'production'));
define('APP_DEBUG',   filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN));
define('DEFAULT_LANG',env('APP_DEFAULT_LANG', 'en'));

// ── Paths ────────────────────────────────────────────────────────────────────
define('ROOT_PATH',   dirname(__DIR__));
define('APP_PATH',    ROOT_PATH . '/app');
define('VIEW_PATH',   APP_PATH  . '/views');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', ROOT_PATH . '/' . env('UPLOAD_PATH', 'public/assets/uploads'));

// ── Roles ────────────────────────────────────────────────────────────────────
define('ROLE_TEACHER',   1);
define('ROLE_PRINCIPAL', 2);
define('ROLE_STUDENT',   3);
define('ROLE_PARENT',    4);

define('ROLE_LABELS', [
    ROLE_TEACHER   => 'teacher',
    ROLE_PRINCIPAL => 'principal',
    ROLE_STUDENT   => 'student',
    ROLE_PARENT    => 'parent',
]);

// ── Grade thresholds ─────────────────────────────────────────────────────────
define('GRADE_PASS',   50);   // minimum passing score
define('GRADE_SCALE', [
    'A' => 90,
    'B' => 80,
    'C' => 70,
    'D' => 60,
    'F' => 0,
]);

define('GPA_SCALE', [
    'A' => 4.0,
    'B' => 3.0,
    'C' => 2.0,
    'D' => 1.0,
    'F' => 0.0,
]);

// ── Error handling ───────────────────────────────────────────────────────────
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
