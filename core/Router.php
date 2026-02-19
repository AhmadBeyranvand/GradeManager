<?php
// core/Router.php

class Router {
    private array $routes = [];

    // ── Route registration ───────────────────────────────────────────────────
    public function get(string $path, string $handler): void {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, string $handler): void {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, string $handler): void {
        // Convert :param notation to named regex groups
        $pattern = preg_replace('/:([a-zA-Z_]+)/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';
        $this->routes[] = compact('method', 'path', 'pattern', 'handler');
    }

    // ── Dispatch ─────────────────────────────────────────────────────────────
    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->getUri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if (!preg_match($route['pattern'], $uri, $matches)) continue;

            // Extract named params only
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

            [$controllerName, $action] = explode('@', $route['handler']);
            $this->callController($controllerName, $action, $params);
            return;
        }

        $this->notFound();
    }

    private function getUri(): string {
        $uri = $_SERVER['REQUEST_URI'];
        // Strip query string
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        // Strip base path so routes work in a subdirectory
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $uri  = substr($uri, strlen($base)) ?: '/';
        return '/' . trim($uri, '/') ?: '/';
    }

    private function callController(string $name, string $action, array $params): void {
        $file = APP_PATH . '/controllers/' . $name . '.php';
        if (!file_exists($file)) {
            $this->notFound();
            return;
        }
        require_once $file;

        if (!class_exists($name)) {
            $this->serverError("Controller class '$name' not found.");
            return;
        }
        $controller = new $name();
        if (!method_exists($controller, $action)) {
            $this->serverError("Action '$action' not found in '$name'.");
            return;
        }
        $controller->$action($params);
    }

    private function notFound(): void {
        http_response_code(404);
        $view = VIEW_PATH . '/shared/404.php';
        if (file_exists($view)) require $view;
        else echo '<h1>404 — Page Not Found</h1>';
    }

    private function serverError(string $msg = ''): void {
        http_response_code(500);
        if (APP_DEBUG) echo "<h1>500 — Server Error</h1><p>$msg</p>";
        else echo '<h1>500 — Server Error</h1>';
    }
}
