<?php
declare(strict_types=1);

// Declaración de función con parámetro
function despedida(string $adios): void
{
    echo $adios . "<br>";
}

// Invocación enviando argumentos
despedida("chao");
despedida("adiós");
?>