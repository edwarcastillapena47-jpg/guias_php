<?php
// La salida real la procesa RouterController (action=salir).
header('Location: index.php?action=login');
exit();
