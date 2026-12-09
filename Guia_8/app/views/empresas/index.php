<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Empresas registradas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<main class="contenedor">
    <h1>Empresas registradas</h1>
    <?php if (isset($_GET['creado'])): ?>
        <p class="exito">La empresa fue registrada correctamente.</p>
    <?php endif; ?>
    <p><a class="boton" href="index.php?accion=crear">Registrar empresa</a></p>
    <?php if (!$empresas): ?>
        <p>No hay empresas registradas.</p>
    <?php else: ?>
        <div class="tabla">
        <table>
            <thead><tr><th>Nombre</th><th>NIT</th><th>Correo</th><th>Teléfono</th><th>Dirección</th></tr></thead>
            <tbody>
            <?php foreach ($empresas as $empresa): ?>
                <tr>
                    <td><?= htmlspecialchars($empresa['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($empresa['nit'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($empresa['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($empresa['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($empresa['direccion'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
