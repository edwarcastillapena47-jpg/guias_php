<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

// FASE 2 (POST): se guarda primero para que el formulario muestre ya los datos nuevos.
UsuarioController::actualizarUsuario();

// FASE 1 (GET): precarga del registro por ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$usuario = UsuarioController::obtenerUsuarioPorId($id);

if (!$usuario) {
    echo '
    <div>
        Usuario no encontrado.
    </div>';

    return;
}
?>
<div>
    <h2>Actualizar Usuario</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= e((string) $usuario['id']) ?>">
        <div>
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario['usuario']) ?>" required>
        </div>

        <div>
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($usuario['email']) ?>" required>
        </div>

        <br>
        <button type="submit">
            Actualizar Usuario
        </button>

        <a href="index.php?action=usuarios">
            Cancelar
        </a>
    </form>
</div>
