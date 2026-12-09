<?php

declare(strict_types=1);

namespace App\Middleware;

class SessionGuard
{
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Protege rutas: si no hay sesión, redirige al login. */
    public static function proteger(): void
    {
        self::iniciarSesion();

        if (empty($_SESSION['usuario_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
    }
}
