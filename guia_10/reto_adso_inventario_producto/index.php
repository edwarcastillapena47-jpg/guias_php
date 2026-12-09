<?php

declare(strict_types=1);

// Carga manual de clases (en la Guía 2 se implementará Composer / Autoload PSR-4)
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/models/ProductoModel.php';
require_once __DIR__ . '/controllers/FormularioController.php';

$app = new \App\Controllers\FormularioController();
$app->procesarPeticion();
$app->cargarPlantilla();
