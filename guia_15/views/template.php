<?php

declare(strict_types=1);

use App\Controllers\FormularioController;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proyecto MVC PHP 8</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:900px;margin:0 auto;padding:1rem}
        nav a{margin-right:1rem}
        table{border-collapse:collapse;width:100%}
        th,td{border:1px solid #ccc;padding:.5rem;text-align:left}
        .msg{padding:.5rem;margin:.5rem 0;border-radius:4px}
        .ok{background:#d4edda}.error{background:#f8d7da}
        label{display:block;margin-top:.5rem}
    </style>
</head>
<body>
<?php include __DIR__ . '/modules/nav.php'; ?>
<main>
<?php (new FormularioController())->traerPaginaController(); ?>
</main>
</body>
</html>
