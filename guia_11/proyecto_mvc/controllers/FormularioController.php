<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = (string) ($_GET['action'] ?? 'index');
        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}
