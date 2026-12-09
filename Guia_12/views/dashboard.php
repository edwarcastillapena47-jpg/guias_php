<?php
use App\Middleware\SessionGuard;
SessionGuard::verificar();
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Panel privado</title></head>
<body>
<h1>Panel de control</h1>
<p>Bienvenido, <?= e((string)$_SESSION['user_name']) ?>.</p>
<p>Rol: <?= e((string)$_SESSION['user_rol']) ?></p>
<p>ID de sesión: <?= e(session_id()) ?></p>
<ul>
  <li><a href="index.php?action=usuarios">Administrar usuarios (ADMIN)</a></li>
  <li><a href="index.php?action=logout">Cerrar sesión segura</a></li>
</ul>
</body>
</html>
