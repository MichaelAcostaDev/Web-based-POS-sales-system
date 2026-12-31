<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
$root = dirname(__DIR__);
if (is_file($root . '/.env')) {
    Dotenv\Dotenv::createImmutable($root)->safeLoad();
}

use App\Core\Database;

try {
    $pdo = Database::connection();
    echo 'DB_OK ' . $pdo->query('select 1')->fetchColumn() . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, 'DB_FAIL ' . $error::class . ': ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
