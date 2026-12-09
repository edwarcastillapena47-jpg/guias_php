<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\ProductoModel;

class FormularioController
{
    private const MENSAJES = [
        'duplicado' => 'Ya existe un producto con ese código.',
        'invalido'  => 'Datos inválidos. Revise código, nombre, precio (>= 0) y stock (entero >= 0).',
        'error'     => 'No fue posible registrar el producto. Intente más tarde.',
    ];

    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = (string) ($_GET['action'] ?? 'index');
        $respuesta = Enlaces::obtenerRutaModulo($action);

        include dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;
    }

    public function procesarPeticion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'producto') {
            self::registrarProductoController();
        }
    }

    public static function registrarProductoController(): void
    {
        $codigo      = trim((string) filter_input(INPUT_POST, 'codigo', FILTER_UNSAFE_RAW));
        $nombre      = trim((string) filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW));
        $descripcion = trim((string) filter_input(INPUT_POST, 'descripcion', FILTER_UNSAFE_RAW));
        $precio      = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $stock       = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

        $valido = preg_match('/^[A-Za-z0-9_-]{2,30}$/', $codigo) === 1
            && $nombre !== '' && mb_strlen($nombre) <= 100
            && mb_strlen($descripcion) <= 255
            && $precio !== false && $precio !== null && $precio >= 0
            && $stock !== false && $stock !== null && $stock >= 0;

        if (!$valido) {
            self::redirigir('index.php?action=producto&estado=invalido');
        }

        // Esta entidad no maneja datos sensibles: no requiere password_hash().
        $resultado = ProductoModel::registrarProductoModel([
            'codigo'      => $codigo,
            'nombre'      => $nombre,
            'descripcion' => $descripcion,
            'precio'      => number_format((float) $precio, 2, '.', ''),
            'stock'       => $stock,
        ]);

        if ($resultado === 'ok') {
            self::redirigir('index.php?action=ok');
        }
        self::redirigir('index.php?action=producto&estado=' . $resultado);
    }

    public static function mensajeEstado(): ?string
    {
        return self::MENSAJES[(string) ($_GET['estado'] ?? '')] ?? null;
    }

    private static function redirigir(string $url): never
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
