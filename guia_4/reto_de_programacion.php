<?php
declare(strict_types=1);

/**
 * Procesa un pedido aplicando un descuento sobre el total.
 *
 * @param array $productos Lista de productos con 'nombre', 'precio', 'cantidad'
 * @param float $descuento Descuento entre 0 y 1 (ej. 0.10 = 10%)
 * @return float Total a pagar
 */
function procesarPedido(array $productos, float $descuento): float
{
    $subtotal = 0.0;

    foreach ($productos as $producto) {
        $subtotal += (float) $producto['precio'] * (int) $producto['cantidad'];
    }

    return $subtotal * (1 - $descuento);
}

/**
 * Formatea moneda con separadores COP.
 */
function formatearMoneda(float $cantidad): string
{
    return "$" . number_format($cantidad, 2, ',', '.');
}

// Datos del carrito
$carrito = [
    ["nombre" => "Aire Acondicionado Inverter", "precio" => 1450000.50, "cantidad" => 1],
    ["nombre" => "Teclado mecánico", "precio" => 180000.00, "cantidad" => 2],
    ["nombre" => "Mouse inalámbrico", "precio" => 95000.00, "cantidad" => 2],
];

$descuento = 0.10; // 10%
$totalPagar = procesarPedido($carrito, $descuento);

// Factura HTML
echo "<h1>Factura de Compra - Girardot</h1>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>";

foreach ($carrito as $item) {
    $subtotal = $item['precio'] * $item['cantidad'];
    echo "<tr>";
    echo "<td>{$item['nombre']}</td>";
    echo "<td>" . formatearMoneda($item['precio']) . "</td>";
    echo "<td>{$item['cantidad']}</td>";
    echo "<td>" . formatearMoneda($subtotal) . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "<h3>Descuento aplicado: " . ($descuento * 100) . "%</h3>";
echo "<h2>Total a pagar: " . formatearMoneda($totalPagar) . "</h2>";
?>