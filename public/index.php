<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/app.php';

use Controllers\AuthController;
use Controllers\CategoryController;
use Controllers\DashboardController;
use Controllers\DemoController;
use Controllers\ProductController;
use Controllers\PurchaseController;
use Controllers\SaleController;
use Controllers\PeopleController;
use Controllers\UserController;
use Controllers\InventoryController;
use Controllers\ReportController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\DemoMiddleware;

$router = new Router();

$router->get('/', function (): void {
    header('Location: /login', true, 302);
    exit;
});

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
// SMS routes are temporarily disabled.
$router->get('/auth/confirm', [AuthController::class, 'showConfirm']);
$router->post('/auth/callback', [AuthController::class, 'callback'], [CsrfMiddleware::class]);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register'], [CsrfMiddleware::class]);
$router->get('/recover', [AuthController::class, 'showRecover']);
$router->post('/recover', [AuthController::class, 'recover'], [CsrfMiddleware::class]);
$router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class, CsrfMiddleware::class]);

$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);
$router->get('/categories', [CategoryController::class, 'index'], [AuthMiddleware::class]);
$router->post('/categories', [CategoryController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->post('/categories/{id}/delete', [CategoryController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/products', [ProductController::class, 'index'], [AuthMiddleware::class]);
$router->post('/products', [ProductController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/purchases', [PurchaseController::class, 'index'], [AuthMiddleware::class]);
$router->post('/purchases', [PurchaseController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/sales', [SaleController::class, 'index'], [AuthMiddleware::class]);
$router->post('/sales', [SaleController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/people', [PeopleController::class, 'index'], [AuthMiddleware::class]);
$router->post('/people', [PeopleController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/users', [UserController::class, 'index'], [AuthMiddleware::class]);
$router->get('/inventory', [InventoryController::class, 'index'], [AuthMiddleware::class]);
$router->get('/reports', [ReportController::class, 'index'], [AuthMiddleware::class]);

$router->get('/demo', [DemoController::class, 'index'], [DemoMiddleware::class]);
$router->get('/demo/dashboard', [DemoController::class, 'dashboard'], [DemoMiddleware::class]);
$router->get('/demo/products', [DemoController::class, 'products'], [DemoMiddleware::class]);
$router->get('/demo/categories', [DemoController::class, 'categories'], [DemoMiddleware::class]);
$router->get('/demo/people', [DemoController::class, 'people'], [DemoMiddleware::class]);
$router->get('/demo/purchases', [DemoController::class, 'purchases'], [DemoMiddleware::class]);
$router->get('/demo/sales', [DemoController::class, 'sales'], [DemoMiddleware::class]);
$router->get('/demo/inventory', [DemoController::class, 'inventory'], [DemoMiddleware::class]);
$router->get('/demo/users', [DemoController::class, 'users'], [DemoMiddleware::class]);
$router->get('/demo/reports', [DemoController::class, 'reports'], [DemoMiddleware::class]);

$router->get('/health', function (): void {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'ok']);
});

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $error) {
    error_log($error->getMessage());
    if (filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL)) {
        http_response_code(500);
        echo '<h1>Application error</h1><pre>' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        http_response_code(500);
        require dirname(__DIR__) . '/views/errors/500.php';
    }
}
