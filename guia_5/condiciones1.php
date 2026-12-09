<?php
declare(strict_types=1);

$hora = 5.5; // 5:30 AM

if ($hora <= 5.0) {
    echo "Rutina normal: duchar, desayunar y tomar bus.<br>";
} elseif ($hora <= 5.5) {
    echo "Rutina ajustada: omitir desayuno y tomar taxi.<br>";
} else {
    echo "Llegada tarde: notificar al jefe.<br>";
}
?>