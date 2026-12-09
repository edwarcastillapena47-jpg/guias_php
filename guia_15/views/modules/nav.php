<nav>
    <a href="index.php?action=inicio">Inicio</a>
    <?php if (!empty($_SESSION['usuario_id'])): ?>
        <a href="index.php?action=dashboard">Dashboard</a>
        <a href="index.php?action=usuarios">Usuarios</a>
        <a href="index.php?action=salir">Salir</a>
    <?php else: ?>
        <a href="index.php?action=registro">Registro</a>
        <a href="index.php?action=login">Ingresar</a>
    <?php endif; ?>
</nav>
<hr>
