<?php
declare(strict_types=1);

/**
 * Calcula la tarifa de facturación de un servicio web.
 *
 * @param string $dia Día de la semana (lunes...domingo)
 * @param int $peticiones Número de peticiones API del ciclo
 * @return float Valor total a facturar
 */
function calcularTarifa(string $dia, int $peticiones): float
{
    $tarifaBase = 0.10;
    $dia = strtolower($dia);

    // Descuento por día
    $factorDia = match ($dia) {
        'lunes', 'martes', 'miércoles', 'miercoles', 'jueves', 'viernes' => 1.00,
        'sábado', 'sabado' => 0.80,
        'domingo' => 0.50,
        default => 1.00,
    };

    // Subtotal por peticiones
    $subtotal = $peticiones * $tarifaBase * $factorDia;

    // Descuento adicional por volumen
    if ($peticiones > 1000) {
        $subtotal *= 0.95; // 5% adicional
    }

    return round($subtotal, 2);
}

/**
 * Formatea un valor monetario.
 */
function formatearMoneda(float $valor): string
{
    return "$" . number_format($valor, 2, '.', ',');
}

// Pruebas
echo "<h2>Sistema de Tarifas de Servicio Web</h2>";

$casos = [
    ["lunes", 800],
    ["sábado", 800],
    ["domingo", 800],
    ["miércoles", 1500],
    ["domingo", 1500],
];

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Día</th><th>Peticiones</th><th>Tarifa total</th></tr>";

foreach ($casos as [$dia, $peticiones]) {
    $total = calcularTarifa($dia, $peticiones);
    echo "<tr>";
    echo "<td>" . ucfirst($dia) . "</td>";
    echo "<td>" . number_format($peticiones, 0, ',', '.') . "</td>";
    echo "<td>" . formatearMoneda($total) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>