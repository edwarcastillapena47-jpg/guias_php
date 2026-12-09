<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class UsuarioModel extends Conexion
{
    /**
     * El nombre de una tabla NO se puede enlazar con bindParam(),
     * por eso se valida contra una lista blanca.
     */
    private const TABLAS_PERMITIDAS = ['usuarios'];

    /**
     * Registra un nuevo usuario usando sentencias preparadas.
     *
     * @param string $tabla Nombre de la tabla (debe estar en la lista blanca)
     * @param array  $datos Claves 'usuario', 'password' (ya con hash) y 'email'
     * @return string 'ok' | 'duplicado' | 'error'
     */
    public static function registrarUsuarioModel(string $tabla, array $datos): string
    {
        if (!in_array($tabla, self::TABLAS_PERMITIDAS, true)) {
            error_log("UsuarioModel: tabla no permitida '{$tabla}'");
            return 'error';
        }

        try {
            $pdo = (new self())->conectar();
            if ($pdo === null) {
                return 'error';
            }

            $sql = "INSERT INTO {$tabla} (usuario, password, email)
                    VALUES (:usuario, :password, :email)";
            $stmt = $pdo->prepare($sql);

            $usuario  = (string) $datos['usuario'];
            $password = (string) $datos['password'];
            $email    = (string) $datos['email'];

            $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);

            return $stmt->execute() ? 'ok' : 'error';
        } catch (PDOException $e) {
            error_log('UsuarioModel::registrarUsuarioModel - ' . $e->getMessage());
            // SQLSTATE 23000 = violación de integridad (UNIQUE: usuario/email repetido)
            return $e->getCode() === '23000' ? 'duplicado' : 'error';
        }
    }
}
