<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Conexion
{
    private const HOST = 'localhost';
    private const DB   = 'mvc_php';
    private const USER = 'root';
    private const PASS = '';

    /** Retorna una conexión PDO o null si falla. */
    protected function conectar(): ?PDO
    {
        try {
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB . ';charset=utf8mb4';
            return new PDO($dsn, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Error de conexión: ' . $e->getMessage());
            return null;
        }
    }
}
