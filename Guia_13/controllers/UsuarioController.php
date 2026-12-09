<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

final class UsuarioController
{
    public function listar(): void
    {
        $usuarios = (new UsuarioModel())->obtenerTodosUsuarios();
        require __DIR__ . '/../views/modules/usuarios.php';
    }
}
