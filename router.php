<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false;
}

if ($path === '/') {
    header('Location: /views/login.php');
    exit;
}

http_response_code(404);
require __DIR__ . '/views/404.php';
