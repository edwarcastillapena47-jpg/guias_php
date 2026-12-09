<?php
declare(strict_types=1);

# 1. Arreglo Asociativo con propiedades personalizadas
$verduras = [
    "verdura1" => "lechuga",
    "verdura2" => "cebolla"
];

echo "Esto es una variable arreglo con propiedades: $verduras[verdura1] <br>";

# 2. Variable Tipo Objeto mediante Casting (object)
$frutas = (object) [
    "fruta1" => "pera",
    "fruta2" => "manzana"
];

// Acceso a propiedad de objeto mediante el operador flecha simple (->)
echo "Esto es una variable objeto: $frutas->fruta1 <br>";
?>