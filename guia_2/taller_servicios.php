<?php
declare(strict_types=1);

// Datos de la empresa
$nombreEmpresa = "Turismo Girardot S.A.S.";
$anioFundacion = 2010;

// Arreglo asociativo del servicio
$servicio = [
    "nombre" => "Tour Panorámico por el Río Magdalena",
    "precio" => 85000.00,
    "disponible" => true,
    "categoria" => "Ecoturismo"
];

// Conversión del arreglo a objeto mediante casting
$servicioObj = (object) $servicio;

// Plantilla HTML con etiquetas <h2> y <br>
echo "<h2>Ficha Técnica del Servicio</h2>";
echo "Empresa: " . $nombreEmpresa . "<br>";
echo "Año de fundación: " . $anioFundacion . "<br>";
echo "Servicio: " . $servicioObj->nombre . "<br>";
echo "Precio: $" . number_format($servicioObj->precio, 0, ',', '.') . "<br>";
echo "Categoría: " . $servicioObj->categoria . "<br>";
echo "Disponible: " . ($servicioObj->disponible ? "Sí" : "No") . "<br>";
?>