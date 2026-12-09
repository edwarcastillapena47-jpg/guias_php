<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar empresa</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="js/validacion.js" defer></script>
</head>
<body>
<main class="contenedor">
    <h1>Registro de empresas</h1>
    <p><a href="index.php">Volver al listado</a></p>

    <?php if ($errores): ?>
        <div class="error"><ul>
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form id="formEmpresa" method="post" action="index.php?accion=crear" novalidate>
        <label>Nombre de la empresa
            <input name="nombre" maxlength="120" required>
        </label>
        <label>NIT
            <input name="nit" maxlength="30" required>
        </label>
        <label>Correo electrónico
            <input name="correo" type="email" maxlength="150" required>
        </label>
        <label>Teléfono
            <input name="telefono" maxlength="30" required>
        </label>
        <label>Dirección
            <input name="direccion" maxlength="180" required>
        </label>
        <button type="submit">Guardar empresa</button>
    </form>
</main>
</body>
</html>
