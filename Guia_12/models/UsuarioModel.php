<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

final class UsuarioModel
{
    public function obtenerPorEmail(string $email): array|false
    {
        $pdo = Database::conectar();
        $sql = 'SELECT id, usuario, email, password, rol FROM usuarios WHERE email = :email LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
}
