<?php
declare(strict_types=1);

namespace App\Middleware;

final class SessionGuard
{
    public static function iniciarSesion(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'use_strict_mode' => true,
            ]);
        }
    }

    public static function verificar(): void
    {
        self::iniciarSesion();
        if (empty($_SESSION['is_logged'])) {
            header('Location: index.php?action=login&error=denegado');
            exit;
        }
    }

    public static function protegerPorRol(array $rolesPermitidos): void
    {
        self::verificar();
        $rol = $_SESSION['user_rol'] ?? '';
        if (!in_array($rol, $rolesPermitidos, true)) {
            http_response_code(403);
            echo 'Acceso prohibido: su rol no tiene permiso para este módulo.';
            exit;
        }
    }

    public static function cerrarSesion(): void
    {
        self::iniciarSesion();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'],
                $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
