<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/' . strtolower(str_replace('\\', '/', $relative)) . '.php';
        if (is_file($file)) require $file;
    }
});

use App\Controllers\AuthController;
use App\Middleware\SessionGuard;

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new AuthController())->login();
        }
        require __DIR__ . '/views/login.php';
        break;

    case 'dashboard':
        SessionGuard::verificar();
        require __DIR__ . '/views/dashboard.php';
        break;

    case 'usuarios':
        SessionGuard::protegerPorRol(['ADMIN']);
        echo '<h1>Módulo de administración de usuarios</h1>';
        echo '<p>Acceso permitido para ADMIN.</p>';
        echo '<p><a href="index.php?action=dashboard">Volver</a></p>';
        break;

    case 'logout':
        SessionGuard::cerrarSesion();
        header('Location: index.php?action=login&salida=ok');
        exit;

    default:
        http_response_code(404);
        echo 'Página no encontrada';
}
