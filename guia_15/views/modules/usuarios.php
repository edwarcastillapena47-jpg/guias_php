<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$usuarios = UsuarioController::listarUsuarios();
?>
<h2>Usuarios</h2>
<table>
    <thead>
        <tr><th>ID</th><th>Usuario</th><th>Email</th><th>Fecha de registro</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php foreach ($usuarios as $usuario): ?>
        <tr>
            <td><?= e((string) $usuario['id']) ?></td>
            <td><?= e($usuario['usuario']) ?></td>
            <td><?= e($usuario['email']) ?></td>
            <td><?= e($usuario['fecha_registro']) ?></td>
            <td>
                <a href="index.php?action=editar&id=<?= e((string) $usuario['id']) ?>">Editar</a> |
                <a href="index.php?action=borrar&id=<?= e((string) $usuario['id']) ?>" onclick="return confirm('¿Está seguro de eliminar este usuario?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
