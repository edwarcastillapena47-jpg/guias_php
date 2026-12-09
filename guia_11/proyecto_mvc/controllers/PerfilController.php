<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * Ejercicio 3 (UML): controlador de la nueva sección "perfil".
 */
class PerfilController
{
    public function mostrarPerfil(): array
    {
        // En la siguiente guía los datos vendrán del modelo (consulta PDO).
        return [
            'usuario' => 'aprendiz.adso',
            'email'   => 'aprendiz@sena.edu.co',
            'ficha'   => '228118',
        ];
    }
}
