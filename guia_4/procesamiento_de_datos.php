<?php
declare(strict_types=1);

/**
 * Imprime un saludo de bienvenida en mayúsculas.
 */
function darBienvenida(string $nombreCompleto): void
{
    echo strtoupper("Bienvenido, $nombreCompleto") . "<br>";
}

/**
 * Calcula la edad a partir del año de nacimiento.
 */
function calcularEdad(int $anioNacimiento): int
{
    $anioActual = (int) date('Y');
    return $anioActual - $anioNacimiento;
}

// Pruebas
darBienvenida("Juan Pérez");
echo "Edad: " . calcularEdad(1995) . " años<br>";
?>