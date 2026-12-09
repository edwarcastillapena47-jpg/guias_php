<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    /**
     * Lista blanca: solo estas claves pueden convertirse en archivos incluidos.
     */
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'inicio'   => 'views/modules/inicio.php',
            'ingreso'  => 'views/modules/ingreso.php',
            'registro' => 'views/modules/registro.php',
            'usuarios' => 'views/modules/usuarios.php',
            'perfil'   => 'views/modules/perfil.php',
            'salir'    => 'views/modules/salir.php',
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            // Se verifica contra la raíz del proyecto, no contra el directorio de trabajo
            if (file_exists(dirname(__DIR__) . DIRECTORY_SEPARATOR . $modulo)) {
                return $modulo;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/registro.php';
        }

        return 'views/modules/error404.php';
    }
}
