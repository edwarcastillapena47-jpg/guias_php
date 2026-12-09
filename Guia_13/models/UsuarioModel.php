<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

final class UsuarioModel
{
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = Database::conectar();
            $sql = 'SELECT id, usuario, email, rol, creado_en FROM usuarios ORDER BY id DESC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error al listar usuarios: ' . $e->getMessage());
            return [];
        }
    }
}
