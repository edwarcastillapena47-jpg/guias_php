<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;
use App\Models\UsuarioModel;

class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            exit();
        }

        $email    = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $usuario = $this->usuarioModel->obtenerPorEmail($email);

        if ($usuario && password_verify($password, $usuario['password'])) {
            SessionGuard::iniciarSesion();
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = (int) $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['usuario'];

            header('Location: index.php?action=dashboard');
            exit();
        }

        header('Location: index.php?action=login&error=1');
        exit();
    }

    public function logout(): void
    {
        SessionGuard::iniciarSesion();
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?action=login');
        exit();
    }
}
