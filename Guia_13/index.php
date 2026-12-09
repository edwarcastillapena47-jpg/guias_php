<?php
declare(strict_types=1);

require_once __DIR__ . '/views/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/' . strtolower(str_replace('\\', '/', $relative)) . '.php';
        if (is_file($file)) require $file;
    }
});

$action = $_GET['action'] ?? 'usuarios';
if ($action === 'usuarios') {
    (new App\Controllers\UsuarioController())->listar();
} else {
    http_response_code(404);
    echo 'Página no encontrada';
}
