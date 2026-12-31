<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
$root = dirname(__DIR__);
Dotenv\Dotenv::createImmutable($root)->safeLoad();

use App\Core\Database;

$pdo = Database::connection();
$pdo->beginTransaction();
try {
    foreach (glob($root . '/database/migrations/*.sql') ?: [] as $file) {
        $pdo->exec(file_get_contents($file));
        echo 'Applied ' . basename($file) . PHP_EOL;
    }
    $pdo->commit();
} catch (Throwable $error) {
    $pdo->rollBack();
    fwrite(STDERR, 'Migration failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
