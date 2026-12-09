<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    private const VISTAS_PERMITIDAS = [
        'inicio'          => 'views/modules/inicio.php',
        'catalogo'        => 'views/modules/catalogo.php',
        'producto'        => 'views/modules/producto.php',
        'registrocliente' => 'views/modules/registrocliente.php',
        'contacto'        => 'views/modules/contacto.php',
        'ok'              => 'views/modules/ok.php',
    ];

    public static function obtenerRutaModulo(string $enlace): string
    {
        if ($enlace === 'index' || $enlace === '') {
            $enlace = 'inicio';
        }

        if (array_key_exists($enlace, self::VISTAS_PERMITIDAS)) {
            $modulo = self::VISTAS_PERMITIDAS[$enlace];
            if (is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . $modulo)) {
                return $modulo;
            }
        }

        return 'views/modules/error404.php';
    }
}
