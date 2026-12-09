<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;

class RouterController
{
    public static function dispatch(): void
    {
        $action = $_GET['action'] ?? '';

        switch ($action) {

            case 'validarLogin':
                (new AuthController())->login();
                break;

            case 'salir':
                (new AuthController())->logout();
                break;

            case 'borrar':
                SessionGuard::proteger();

                $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

                if ($id > 0) {
                    UsuarioController::eliminarUsuario($id);
                }

                header('Location: index.php?action=usuarios');
                exit();

            default:
                // Sin acción especial: FormularioController resuelve la vista
                break;
        }
    }
}
