<?php

declare(strict_types=1);

use Dotenv\Dotenv;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';
require_once $root . '/includes/functions.php';
require_once $root . '/Router.php';

Dotenv::createImmutable($root)->safeLoad();
Dotenv::createImmutable($root . '/includes')->safeLoad();

$secure = filter_var($_ENV['SESSION_COOKIE_SECURE'] ?? getenv('SESSION_COOKIE_SECURE') ?: false, FILTER_VALIDATE_BOOL);
session_set_cookie_params([
    'httponly' => true,
    'secure' => $secure,
    'samesite' => 'Lax',
]);
session_start();
if (empty($_SESSION['_initialized'])) {
    session_regenerate_id(true);
    $_SESSION['_initialized'] = true;
}
