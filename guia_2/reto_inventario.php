<?php
declare(strict_types=1);

/**
 * RETO DE PROGRAMACIÓN ADSO: Sistema de Inventario de Servicios
 * Contexto: Empresa Hotelera de Girardot
 */

// 1. Estructura de categoría basada en objeto stdClass
$categoria = (object) [
    "id" => 101,
    "nombre" => "Hospedaje Ejecutivo",
    "impuesto" => 0.19
];

// 2. Inventario de servicios compuesto por arreglo de arreglos asociativos
$inventario = [
    [
        "sku" => "SERV-001",
        "nombre" => "Habitación Suite Vista al Río",
        "precioBase" => 250000.00,
        "activo" => true
    ],
    [
        "sku" => "SERV-002",
        "nombre" => "Pasadía Campestre Familiar",
        "precioBase" => 85000.00,
        "activo" => true
    ]
];

// 3. Función para calcular el precio final con impuesto
function calcularPrecioFinal(float $precioBase, float $impuesto): float
{
    return $precioBase * (1 + $impuesto);
}

// 4. Salida formateada en HTML
echo "<h2>Inventario de Servicios</h2>";
echo "<p><strong>Categoría:</strong> {$categoria->nombre} (ID {$categoria->id})</p>";
echo "<p><strong>Impuesto aplicable:</strong> " . ($categoria->impuesto * 100) . "%</p>";

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<thead>";
echo "<tr>
        <th>SKU</th>
        <th>Servicio</th>
        <th>Precio base</th>
        <th>Precio final con IVA</th>
        <th>Estado</th>
      </tr>";
echo "</thead>";
echo "<tbody>";

$totalInventario = 0.0;

foreach ($inventario as $servicio) {
    $precioFinal = calcularPrecioFinal(
        (float) $servicio["precioBase"],
        (float) $categoria->impuesto
    );

    $estado = $servicio["activo"] ? "Activo" : "Inactivo";

    if ($servicio["activo"]) {
        $totalInventario += $precioFinal;
    }

    echo "<tr>";
    echo "<td>{$servicio['sku']}</td>";
    echo "<td>{$servicio['nombre']}</td>";
    echo "<td>$" . number_format($servicio["precioBase"], 0, ',', '.') . "</td>";
    echo "<td>$" . number_format($precioFinal, 0, ',', '.') . "</td>";
    echo "<td>{$estado}</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";

echo "<h3>Valor total de servicios activos: $" . number_format($totalInventario, 0, ',', '.') . "</h3>";
?>