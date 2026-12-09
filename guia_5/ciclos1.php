<?php
declare(strict_types=1);

// Caso 1: echo ANTES de incrementar
$n = 1;
while ($n < 5) {
    echo $n . " ";
    $n++;
}
// Muestra: 1 2 3 4
echo "<br>";

// Caso 2: incrementar ANTES de echo
$n = 1;
while ($n < 5) {
    $n++;
    echo $n . " ";
}
// Muestra: 2 3 4 5
echo "<br>";

// Caso 3: incluyendo el límite con <=
$n = 1;
while ($n <= 5) {
    echo $n . " ";
    $n++;
}
// Muestra: 1 2 3 4 5
?>