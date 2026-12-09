<?php
declare(strict_types=1);

// Creación de estructuras genéricas con stdClass
$automovil1 = (object) [
    "marca" => "Toyota",
    "modelo" => "Corolla"
];

$automovil2 = (object) [
    "marca" => "Hyundai",
    "modelo" => "Accent Vision"
];

// Función global que recibe un objeto genérico
function mostrar($automovil): void
{
    echo "Hola, soy un $automovil->marca modelo $automovil->modelo<br>";
}

// Invocaciones
mostrar($automovil1);
mostrar($automovil2);
?>