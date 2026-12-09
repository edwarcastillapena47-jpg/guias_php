<?php
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Iniciar sesión</title></head>
<body>
<h1>Ingreso al sistema</h1>
<?php if ($error === 'credenciales'): ?><p>Credenciales incorrectas.</p><?php endif; ?>
<?php if ($error === 'denegado'): ?><p>Acceso denegado. Inicie sesión.</p><?php endif; ?>
<?php if (isset($_GET['salida'])): ?><p>Sesión cerrada correctamente.</p><?php endif; ?>
<form method="post" action="index.php?action=login">
  <label>Correo: <input type="email" name="email" required></label><br>
  <label>Contraseña: <input type="password" name="password" required></label><br>
  <button type="submit">Ingresar</button>
</form>
</body>
</html>
