<?php
declare(strict_types=1);

// Componente backend con Strict Types en PHP 8.x

function calcularValorStock(int $cantidad, float $precioUnitario): float
{
    return $cantidad * $precioUnitario;
}

$producto = [
    "sku" => "PROD-GIR-104",
    "descripcion" => "Aire Acondicionado Inverter 12000 BTU",
    "stock" => 15,
    "precio_costo" => 1450000.50,
    "activo" => true
];

// Casting explícito a stdClass
$productoObj = (object)$producto;

// Cálculo con tipado estricto
$totalStock = calcularValorStock($productoObj->stock, $productoObj->precio_costo);

echo "<h1>REPORTE DE INVENTARIO - SUCURSAL GIRARDOT</h1>";
echo "SKU: " . $productoObj->sku . "<br>";
echo "Producto: " . $productoObj->descripcion . "<br>";
echo "Unidades en Stock: " . $productoObj->stock . "<br>";
echo "Valor Total Stock: $" . number_format($totalStock, 2, ',', '.') . " COP<br><br>";

echo "<h3>Auditoría de Memoria del Objeto de Dominio:</h3>";
var_dump($productoObj);
?>