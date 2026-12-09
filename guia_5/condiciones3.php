<?php
declare(strict_types=1);

$medioTransporte = "taxi";

$mensaje = match ($medioTransporte) {
    "bus" => "Tomar transporte público.",
    "taxi" => "Tomar taxi privado para llegar a tiempo.",
    "bicicleta" => "Usar bicicleta.",
    default => "Medio de transporte no reconocido.",
};

echo $mensaje . "<br>";
?>