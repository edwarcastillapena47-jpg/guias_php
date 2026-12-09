<?php

declare(strict_types=1);

// Buffer de salida: permite usar header() desde las vistas (SessionGuard, redirecciones).
ob_start();

// Helpers
require_once 'views/helpers.php';

// Modelos
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

// Middleware
require_once 'middleware/SessionGuard.php';

// Controladores
require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UsuarioController.php';

// Importamos RouterController.php
require_once 'controllers/RouterController.php';

\App\Middleware\SessionGuard::iniciarSesion();

// El router atiende las acciones especiales (validarLogin, salir, borrar)
\App\Controllers\RouterController::dispatch();

// Si no fue una acción especial, se carga la plantilla
$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
