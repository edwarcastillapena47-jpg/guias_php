<?php
declare(strict_types=1);

$medioTransporte = "taxi";

switch ($medioTransporte) {
    case "bus":
        echo "Tomar transporte público.<br>";
        break;
    case "taxi":
        echo "Tomar taxi privado para llegar a tiempo.<br>";
        break;
    case "bicicleta":
        echo "Usar bicicleta.<br>";
        break;
    default:
        echo "Medio de transporte no reconocido.<br>";
        break;
}
?>