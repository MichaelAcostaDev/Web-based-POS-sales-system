<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\PurchaseController;
use App\Controllers\SaleController;
use App\Controllers\DemoController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\DemoMiddleware;

$router->get('/health', function () {
    App\Support\Response::json([
        'status' => 'ok',
        'database' => App\Core\Database::isConfigured() ? 'configured' : 'not_configured',
    ]);
});

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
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
$router->get('/demo', [DemoController::class, 'index'], [DemoMiddleware::class]);
$router->get('/demo/dashboard', [DemoController::class, 'dashboard'], [DemoMiddleware::class]);
$router->get('/demo/products', [DemoController::class, 'products'], [DemoMiddleware::class]);
$router->get('/demo/categories', [DemoController::class, 'categories'], [DemoMiddleware::class]);
