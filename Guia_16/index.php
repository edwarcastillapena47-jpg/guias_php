<?php
declare(strict_types=1);
require_once __DIR__ . '/views/helpers.php';
$mod = $_GET['mod'] ?? 'productos';
$accion = $_GET['accion'] ?? 'listar';

try {
    if ($mod === 'categorias') {
        require_once __DIR__ . '/controllers/CategoriaController.php';
        $controller = new CategoriaController();
        match ($accion) {
            'guardar' => ($_SERVER['REQUEST_METHOD'] === 'POST') ? $controller->guardar() : $controller->listar(),
            'editar' => $controller->editar(),
            'eliminar' => ($_SERVER['REQUEST_METHOD'] === 'POST') ? $controller->eliminar() : $controller->listar(),
            default => $controller->listar(),
        };
    } elseif ($mod === 'productos') {
        require_once __DIR__ . '/controllers/ProductoController.php';
        $controller = new ProductoController();
        match ($accion) {
            'crear', 'editar' => $controller->formulario(),
            'guardar' => ($_SERVER['REQUEST_METHOD'] === 'POST') ? $controller->guardar() : $controller->listar(),
            'eliminar' => ($_SERVER['REQUEST_METHOD'] === 'POST') ? $controller->eliminar() : $controller->listar(),
            default => $controller->listar(),
        };
    } else {
        http_response_code(404);
        echo 'Módulo no encontrado';
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Ocurrió un error al procesar la solicitud. Revise la configuración y los registros del servidor.';
}
