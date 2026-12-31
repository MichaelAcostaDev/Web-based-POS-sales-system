<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/app.php';

use App\Core\Router;

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $error) {
    error_log($error->getMessage());
    if (filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL)) {
        http_response_code(500);
        echo '<h1>Application error</h1><pre>' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        http_response_code(500);
        require dirname(__DIR__) . '/resources/views/errors/500.php';
    }
}
