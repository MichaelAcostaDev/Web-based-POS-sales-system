<?php

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $action, array $middleware = []): void
    {
        $this->add('GET', $path, $action, $middleware);
    }

    public function post(string $path, callable|array $action, array $middleware = []): void
    {
        $this->add('POST', $path, $action, $middleware);
    }

    public function add(string $method, string $path, callable|array $action, array $middleware = []): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => rtrim($path, '/') ?: '/',
            'action' => $action,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rtrim($path, '/') ?: '/';
        $method = strtoupper($method);
        $methodMatched = false;

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([A-Za-z_][A-Za-z0-9_]*)\}/', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            if ($route['method'] !== $method) {
                $methodMatched = true;
                continue;
            }

            foreach ($route['middleware'] as $middleware) {
                $instance = is_string($middleware) ? new $middleware() : $middleware;
                if (method_exists($instance, 'handle') && $instance->handle() === false) {
                    return;
                }
            }

            if (is_callable($route['action'])) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $route['action'](...array_values($params));
                return;
            }
            [$controllerName, $methodName] = $route['action'];
            $controller = new $controllerName();
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $controller->$methodName(...array_values($params));
            return;
        }

        if ($methodMatched) {
            http_response_code(405);
            header('Allow: ' . $this->allowedMethods($path));
            echo '405 Method Not Allowed';
            return;
        }

        http_response_code(404);
        require dirname(__DIR__, 2) . '/resources/views/errors/404.php';
    }

    private function allowedMethods(string $path): string
    {
        $methods = [];
        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([A-Za-z_][A-Za-z0-9_]*)\}/', '(?P<$1>[^/]+)', $route['path']);
            if (preg_match('#^' . $pattern . '$#', $path)) {
                $methods[] = $route['method'];
            }
        }
        return implode(', ', array_values(array_unique($methods)));
    }
}
