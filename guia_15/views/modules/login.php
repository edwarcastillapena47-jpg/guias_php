<h2>Ingresar</h2>
<?php if (isset($_GET['error'])): ?>
    <div class="msg error">Credenciales incorrectas.</div>
<?php endif; ?>
<form method="POST" action="index.php?action=validarLogin">
    <label for="email">Correo Electrónico</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>

    <br><br>
    <button type="submit">Ingresar</button>
</form>
