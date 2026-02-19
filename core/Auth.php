<?php
// core/Auth.php

class Auth {

    // ── Login ────────────────────────────────────────────────────────────────
    public static function attempt(string $email, string $password): bool {
        $db   = Database::getInstance();
        $stmt = $db->prepare(
            "SELECT id, role_id, full_name, email, password_hash, preferred_lang,
                    dark_mode, is_active
             FROM users
             WHERE email = ?
             LIMIT 1"
        );
        $stmt->execute([trim($email)]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        if (!$user['is_active']) {
            throw new RuntimeException('account_inactive');
        }

        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);

        // Store safe user data in session (never store password hash)
        unset($user['password_hash']);
        $_SESSION['user']       = $user;
        $_SESSION['logged_in']  = true;
        $_SESSION['login_time'] = time();

        // Apply user preferences immediately
        $_SESSION['lang']       = $user['preferred_lang'] ?? DEFAULT_LANG;
        $_SESSION['dark_mode']  = (bool) $user['dark_mode'];

        return true;
    }

    // ── Logout ───────────────────────────────────────────────────────────────
    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']
            );
        }
        session_destroy();
    }

    // ── Checks ───────────────────────────────────────────────────────────────
    public static function check(): bool {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function user(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int {
        return isset($_SESSION['user']['id']) ? (int) $_SESSION['user']['id'] : null;
    }

    public static function role(): ?int {
        return isset($_SESSION['user']['role_id']) ? (int) $_SESSION['user']['role_id'] : null;
    }

    public static function isTeacher(): bool {
        return self::role() === ROLE_TEACHER;
    }

    public static function isPrincipal(): bool {
        return self::role() === ROLE_PRINCIPAL;
    }

    public static function isStudent(): bool {
        return self::role() === ROLE_STUDENT;
    }

    public static function isParent(): bool {
        return self::role() === ROLE_PARENT;
    }

    // ── Redirect helper: sends user to their role dashboard ──────────────────
    public static function dashboardUrl(): string {
        return match (self::role()) {
            ROLE_TEACHER   => APP_URL . '/teacher/dashboard',
            ROLE_PRINCIPAL => APP_URL . '/principal/dashboard',
            ROLE_STUDENT   => APP_URL . '/student/dashboard',
            ROLE_PARENT    => APP_URL . '/parent/dashboard',
            default        => APP_URL . '/login',
        };
    }

    // ── Session timeout check ────────────────────────────────────────────────
    public static function checkTimeout(): bool {
        $lifetime = (int) env('SESSION_LIFETIME', 7200);
        if (self::check() && (time() - ($_SESSION['login_time'] ?? 0)) > $lifetime) {
            self::logout();
            return false;
        }
        // Refresh timestamp on activity
        $_SESSION['login_time'] = time();
        return true;
    }

    // ── Password helpers ─────────────────────────────────────────────────────
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, [
            'cost' => (int) env('BCRYPT_COST', 12),
        ]);
    }

    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
}
