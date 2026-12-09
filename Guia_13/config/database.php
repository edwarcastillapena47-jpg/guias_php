<?php
declare(strict_types=1);

namespace App\Config;

use PDO;

final class Database
{
    public static function conectar(): PDO
    {
        $host = '127.0.0.1';
        $db = 'curso_php_mvc';
        $user = 'root';
        $pass = '';
        return new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
