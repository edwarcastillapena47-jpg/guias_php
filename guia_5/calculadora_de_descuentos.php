<?php
declare(strict_types=1);

/**
 * Calcula el descuento aplicable según el día.
 *
 * @param string $dia Día de la semana
 * @return float Factor de descuento (1.0 = sin descuento, 0.9 = 10%)
 */
function factorDescuentoDia(string $dia): float
{
    return match (strtolower($dia)) {
        'lunes', 'martes', 'miércoles', 'miercoles', 'jueves', 'viernes' => 1.00,
        'sábado', 'sabado' => 0.90,
        'domingo' => 0.80,
        default => 1.00,
    };
}

/**
 * Calcula el total a pagar por un cliente.
 *
 * @param float $monto Monto base
 * @param float $factor Factor de descuento por día
 * @param bool $clienteFrecuente Indica si aplica descuento adicional del 5%
 * @return float Total a pagar
 */
function calcularTotalCliente(float $monto, float $factor, bool $clienteFrecuente): float
{
    $total = $monto * $factor;

    if ($clienteFrecuente) {
        $total *= 0.95;
    }

    return round($total, 2);
}

/**
 * Formatea moneda.
 */
function formatoMoneda(float $valor): string
{
    return "$" . number_format($valor, 2, ',', '.');
}

// Configuración del día
$diaFacturacion = "sábado";
$factor = factorDescuentoDia($diaFacturacion);

// Simulación de 10 clientes con montos y frecuencia variables
$clientes = [
    ["nombre" => "Cliente 01", "monto" => 250000, "frecuente" => true],
    ["nombre" => "Cliente 02", "monto" => 180000, "frecuente" => false],
    ["nombre" => "Cliente 03", "monto" => 95000,  "frecuente" => true],
    ["nombre" => "Cliente 04", "monto" => 320000, "frecuente" => false],
    ["nombre" => "Cliente 05", "monto" => 410000, "frecuente" => true],
    ["nombre" => "Cliente 06", "monto" => 150000, "frecuente" => false],
    ["nombre" => "Cliente 07", "monto" => 275000, "frecuente" => true],
    ["nombre" => "Cliente 08", "monto" => 500000, "frecuente" => false],
    ["nombre" => "Cliente 09", "monto" => 620000, "frecuente" => true],
    ["nombre" => "Cliente 10", "monto" => 130000, "frecuente" => false],
];

// Facturación con ciclo for
echo "<h1>Facturación del día: " . ucfirst($diaFacturacion) . "</h1>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>#</th>
        <th>Cliente</th>
        <th>Monto base</th>
        <th>Frecuente</th>
        <th>Total a pagar</th>
      </tr>";

$totalGeneral = 0.0;

for ($i = 0; $i < count($clientes); $i++) {
    $cliente = $clientes[$i];
    $total = calcularTotalCliente($cliente["monto"], $factor, $cliente["frecuente"]);
    $totalGeneral += $total;

    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>" . $cliente["nombre"] . "</td>";
    echo "<td>" . formatoMoneda($cliente["monto"]) . "</td>";
    echo "<td>" . ($cliente["frecuente"] ? "Sí" : "No") . "</td>";
    echo "<td>" . formatoMoneda($total) . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "<h2>Total general facturado: " . formatoMoneda($totalGeneral) . "</h2>";
?>