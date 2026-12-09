<?php

use App\Controllers\FormularioController;

$mensaje = FormularioController::mensajeEstado();
?>
<section class="contenido-modulo">
    <h2>Registro de Usuarios</h2>

    <?php if ($mensaje !== null): ?>
        <div class="alerta error"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <!-- Sin atributo action: se envía a la misma URL (index.php?action=registro) -->
    <form method="post">
        <div>
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required minlength="3" maxlength="50">
        </div>
        <div>
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required maxlength="100">
        </div>
        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        <button type="submit" class="btn btn-primary">Registrar Cuenta</button>
    </form>
</section>
