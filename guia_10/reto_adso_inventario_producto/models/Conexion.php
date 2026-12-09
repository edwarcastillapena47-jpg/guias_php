<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Conexion
{
    private string $host = 'localhost';
    private string $dbName = 'inventario_adso';
    private string $user = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    /**
     * Protegido: solo la clase y sus hijas (los modelos) obtienen el PDO.
     */
    protected function conectar(): ?PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            return new PDO($dsn, $this->user, $this->password, $opciones);
        } catch (PDOException $e) {
            // Nunca se muestra el mensaje al usuario: solo al log del servidor
            error_log('Error de conexión a la base de datos: ' . $e->getMessage());
            return null;
        }
    }
}
