<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Middleware\SessionGuard;

final class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            exit;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = (string)($_POST['password'] ?? '');

        if (!$email || $password === '') {
            header('Location: index.php?action=login&error=credenciales');
            exit;
        }

        $usuario = (new UsuarioModel())->obtenerPorEmail($email);
        if (!$usuario || !password_verify($password, $usuario['password'])) {
            header('Location: index.php?action=login&error=credenciales');
            exit;
        }

        SessionGuard::iniciarSesion();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$usuario['id'];
        $_SESSION['user_name'] = $usuario['usuario'];
        $_SESSION['user_rol'] = $usuario['rol'];
        $_SESSION['is_logged'] = true;

        header('Location: index.php?action=dashboard');
        exit;
    }
}
