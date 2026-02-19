<?php
// core/Controller.php

class Controller {

    // ── View renderer ────────────────────────────────────────────────────────
    protected function view(string $template, array $data = []): void {
        // Make data keys available as variables in the view
        extract($data, EXTR_SKIP);

        // Template path: "teacher/dashboard" → app/views/teacher/dashboard.php
        $file = VIEW_PATH . '/' . ltrim($template, '/') . '.php';

        if (!file_exists($file)) {
            throw new RuntimeException("View not found: $file");
        }
        require $file;
    }

    // ── Redirect ─────────────────────────────────────────────────────────────
    protected function redirect(string $path, int $code = 302): never {
        $url = str_starts_with($path, 'http') ? $path : APP_URL . '/' . ltrim($path, '/');
        http_response_code($code);
        header("Location: $url");
        exit;
    }

    // ── JSON response ────────────────────────────────────────────────────────
    protected function json(mixed $data, int $code = 200): never {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── Flash messages ───────────────────────────────────────────────────────
    protected function flash(string $type, string $message): void {
        // $type: 'success' | 'error' | 'warning' | 'info'
        $_SESSION['flash'][] = compact('type', 'message');
    }

    protected function getFlash(): array {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    // ── CSRF ─────────────────────────────────────────────────────────────────
    protected function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes((int) env('CSRF_TOKEN_LENGTH', 32)));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): void {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            $this->flash('error', 'Session expired. Please try again.');
            $this->redirect('login');
        }
    }

    // ── Auth guard ───────────────────────────────────────────────────────────
    protected function requireAuth(): void {
        if (!Auth::check()) {
            $this->flash('warning', __('login_required'));
            $this->redirect('login');
        }
    }

    protected function requireRole(int ...$roles): void {
        $this->requireAuth();
        if (!in_array(Auth::user()['role_id'], $roles, true)) {
            http_response_code(403);
            $this->view('shared/403');
            exit;
        }
    }

    // ── Input helpers ────────────────────────────────────────────────────────
    protected function input(string $key, mixed $default = null): mixed {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function sanitize(string $value): string {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    // ── Pagination ───────────────────────────────────────────────────────────
    protected function paginate(int $total, int $perPage = 20): array {
        $page      = max(1, (int) ($this->input('page', 1)));
        $totalPages= (int) ceil($total / $perPage);
        $offset    = ($page - 1) * $perPage;
        return compact('page', 'perPage', 'total', 'totalPages', 'offset');
    }
}
