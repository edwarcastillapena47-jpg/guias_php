<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $host = '127.0.0.1';
        $dbName = 'mvc_empresas';
        $username = 'root';
        $password = '';

        $dsn = "mysql:host={$host};dbname={$dbName};charset=utf8mb4";

        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
