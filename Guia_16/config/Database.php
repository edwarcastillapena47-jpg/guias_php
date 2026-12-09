<?php
declare(strict_types=1);

final class Database
{
    public static function conectar(): PDO
    {
        $host = '127.0.0.1';
        $db = 'mvc_relacional';
        $user = 'root';
        $pass = ''; // Cambiar según la configuración local de MySQL.

        return new PDO(
            "mysql:host={$host};dbname={$db};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}
