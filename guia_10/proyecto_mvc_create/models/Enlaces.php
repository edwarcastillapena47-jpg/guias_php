<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'registro' => 'views/modules/registro.php',
            'ok'       => 'views/modules/ok.php',
        ];

        if ($enlace === 'index' || $enlace === '') {
            $enlace = 'registro';
        }

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            if (is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . $modulo)) {
                return $modulo;
            }
        }

        return 'views/modules/error404.php';
    }
}
