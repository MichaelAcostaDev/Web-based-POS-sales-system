<?php

namespace App\Core;

use App\Support\Env;
use PDO;
use RuntimeException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $host = Env::get('SUPABASE_DB_HOST');
        $port = Env::get('SUPABASE_DB_PORT', 5432);
        $database = Env::get('SUPABASE_DB_DATABASE', 'postgres');
        $username = Env::get('SUPABASE_DB_USERNAME');
        $password = Env::get('SUPABASE_DB_PASSWORD');

        if (!$host || !$username || !$password) {
            throw new RuntimeException('Missing Supabase PostgreSQL configuration');
        }

        self::$pdo = new PDO(
            "pgsql:host={$host};port={$port};dbname={$database};sslmode=require",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return self::$pdo;
    }

    public static function isConfigured(): bool
    {
        return (bool) (
            Env::get('SUPABASE_DB_HOST')
            && Env::get('SUPABASE_DB_USERNAME')
            && Env::get('SUPABASE_DB_PASSWORD')
        );
    }
}
