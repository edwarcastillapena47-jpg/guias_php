<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proyecto MVC – Guía 09</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
<header class="encabezado">
    <h1>Aplicando el patrón MVC</h1>
    <p>Proyecto de aprendizaje ADSO – PHP 8.x</p>
</header>

<nav class="menu">
    <a href="index.php?action=index">Inicio</a>
    <a href="index.php?action=nosotros">Nosotros</a>
    <a href="index.php?action=servicios">Servicios</a>
    <a href="index.php?action=contactenos">Contáctenos</a>
</nav>

<main class="contenido">
    <?php
    $mvc = new MVCController();
    $mvc->enlacesPaginasController();
    ?>
</main>

<footer class="pie">
    <p>Ejercicio académico de arquitectura Modelo–Vista–Controlador.</p>
</footer>
</body>
</html>
