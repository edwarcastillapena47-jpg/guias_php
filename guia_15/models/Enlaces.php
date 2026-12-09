<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'index'     => 'views/modules/inicio.php',
            'inicio'    => 'views/modules/inicio.php',
            'ingreso'   => 'views/modules/login.php',
            'registro'  => 'views/modules/registro.php',
            'usuarios'  => 'views/modules/usuarios.php',
            'login'     => 'views/modules/login.php',
            'dashboard' => 'views/modules/dashboard.php',
            'editar'    => 'views/modules/editar.php',
            'borrar'    => 'views/modules/usuarios.php',
            'salir'     => 'views/modules/salir.php',
        ];

        // Lista blanca: cualquier otra cosa va a la página 404
        return $vistasPermitidas[$enlace] ?? 'views/modules/error404.php';
    }
}
