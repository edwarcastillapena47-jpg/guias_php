<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
?>
<h2>Registro de Usuario</h2>
<form method="POST">
    <label for="usuario">Nombre de Usuario</label>
    <input type="text" id="usuario" name="usuario" required>

    <label for="email">Correo Electrónico</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" minlength="6" required>

    <br><br>
    <button type="submit">Registrar</button>
</form>
<?php UsuarioController::registrarUsuario(); ?>
