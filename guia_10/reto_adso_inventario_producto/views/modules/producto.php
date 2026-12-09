<?php

use App\Controllers\FormularioController;

$mensaje = FormularioController::mensajeEstado();
?>
<section class="contenido-modulo">
    <h2>Registro de Producto</h2>

    <?php if ($mensaje !== null): ?>
        <div class="alerta error"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post">
        <div>
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" required minlength="2" maxlength="30">
        </div>
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required maxlength="100">
        </div>
        <div>
            <label for="descripcion">Descripción</label>
            <input type="text" id="descripcion" name="descripcion" maxlength="255">
        </div>
        <div>
            <label for="precio">Precio (COP)</label>
            <input type="number" id="precio" name="precio" required min="0" step="0.01">
        </div>
        <div>
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" required min="0" step="1">
        </div>
        <button type="submit" class="btn btn-primary">Registrar Producto</button>
    </form>
</section>
