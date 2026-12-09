<?php
declare(strict_types=1);

/**
 * Calcula el IVA de un monto.
 *
 * @param float $monto Monto base
 * @param float $tasa  Tasa del impuesto (por defecto 0.19)
 * @return float Valor del impuesto
 */
function calcularIVA(float $monto, float $tasa = 0.19): float
{
    return $monto * $tasa;
}

/**
 * Formatea una cantidad monetaria con símbolo $ y separadores.
 *
 * @param float $cantidad Valor a formatear
 * @return string Cadena formateada
 */
function formatearMoneda(float $cantidad): string
{
    return "$" . number_format($cantidad, 2, ',', '.');
}

// Prueba de ejecución
$monto = 250000.00;
$iva = calcularIVA($monto);

echo "<h2>Módulo de Operaciones Financieras</h2>";
echo "Monto base: " . formatearMoneda($monto) . "<br>";
echo "IVA (19%): " . formatearMoneda($iva) . "<br>";
echo "Total con IVA: " . formatearMoneda($monto + $iva) . "<br>";
?>