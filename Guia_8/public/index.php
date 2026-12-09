<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Empresa.php';
require_once __DIR__ . '/../app/controllers/EmpresaController.php';

try {
    $db = Database::connect();
    $controller = new EmpresaController(new Empresa($db));
    $accion = $_GET['accion'] ?? 'listar';

    if ($accion === 'crear') {
        $controller->crear();
    } else {
        $controller->index();
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'No fue posible conectar con el sistema. Revise la configuración de la base de datos.';
}
