<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class UsuarioModel extends Conexion
{
    // Registrar usuario (la contraseña llega ya hasheada)
    public function registrarUsuarioModel(array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO usuarios (usuario, email, password) VALUES (:usuario, :email, :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
            $stmt->bindParam(':password', $datos['password'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::registrarUsuarioModel: ' . $e->getMessage());
            return false;
        }
    }

    // Guía 14, paso 4: solo usuarios activos
    public function obtenerPorEmail(string $email): array|false
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email, password FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            // fetch() extrae únicamente un registro puntual
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::obtenerPorEmail: ' . $e->getMessage());
            return false;
        }
    }

    // Guía 14, paso 2: solo usuarios activos
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, usuario, email, fecha_registro FROM usuarios WHERE activo = 1 ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            // fetchAll con FETCH_ASSOC retorna matriz asociativa pura
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::obtenerTodosUsuarios: ' . $e->getMessage());
            return [];
        }
    }

    // Guía 14, pasos 3 y 5: consultar usuario activo por ID
    public function obtenerUsuarioPorId(int $id): array|false
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email FROM usuarios WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Retornamos el usuario con el id enviado.
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::obtenerUsuarioPorId: ' . $e->getMessage());
            return false;
        }
    }

    // Guía 14, paso 6: actualizar usuario
    public function actualizarUsuario(int $id, array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE usuarios SET usuario = :usuario, email = :email WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::actualizarUsuario: ' . $e->getMessage());
            return false;
        }
    }

    // Guía 14, paso 7: eliminar usuario con DELETE SOFT (borrado lógico)
    public function eliminarUsuario(int $id): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE usuarios SET activo = 0 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en UsuarioModel::eliminarUsuario: ' . $e->getMessage());
            return false;
        }
    }
}
