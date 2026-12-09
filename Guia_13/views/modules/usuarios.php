<?php
use function Views\e;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Listado de usuarios</title>
  <style>
    body{font-family:Arial,sans-serif;margin:2rem;color:#222}
    table{border-collapse:collapse;width:100%}
    th,td{border:1px solid #bbb;padding:.65rem;text-align:left}
    th{background:#eee}
  </style>
</head>
<body>
<h1>Usuarios registrados</h1>
<?php if ($usuarios === []): ?>
  <p>No hay usuarios registrados.</p>
<?php else: ?>
<table>
  <thead><tr><th>ID</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Fecha de registro</th></tr></thead>
  <tbody>
  <?php foreach ($usuarios as $usuario): ?>
    <tr>
      <td><?= (int)$usuario['id'] ?></td>
      <td><?= e((string)$usuario['usuario']) ?></td>
      <td><?= e((string)$usuario['email']) ?></td>
      <td><?= e((string)$usuario['rol']) ?></td>
      <td><?= e((string)$usuario['creado_en']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>
</body>
</html>
