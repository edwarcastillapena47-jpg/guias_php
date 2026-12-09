<?php
declare(strict_types=1);

// Oferta turística de Girardot
$empresa = "Girardot Travel & Tours";
$fundacion = 2018;

$servicio = [
    "nombre" => "Paseo Náutico por el Río Magdalena",
    "precio_cop" => 85000,
    "disponible" => true,
    "categoria" => "Ecoturismo"
];

// Casting a objeto stdClass
$servicioObj = (object)$servicio;

echo "<h2>Ficha Técnica del Servicio - $empresa (Fundada en $fundacion)</h2>";
echo "<br>Servicio: " . $servicioObj->nombre . "<br>";
echo "Precio COP: $" . number_format($servicioObj->precio_cop, 2, ',', '.') . "<br>";
echo "Categoría: " . $servicioObj->categoria . "<br>";
echo "Estado: " . ($servicioObj->disponible ? "Disponible" : "Agotado") . "<br><br>";

echo "<h3>Inspección Diagnóstica de Memoria:</h3>";
var_dump($servicioObj);
?>