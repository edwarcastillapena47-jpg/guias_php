<?php require __DIR__ . '/../helpers.php'; headerView(isset($producto) && $producto ? 'Editar producto' : 'Registrar producto'); ?>
<?php if (!empty($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<?php if (!$categorias): ?><p class="error">Primero debe crear una categoría.</p><?php endif; ?>
<form method="post" action="index.php?mod=productos&accion=guardar">
<input type="hidden" name="id" value="<?= e($producto['id'] ?? '') ?>">
<label>Categoría<br><select name="categoria_id" required>
<option value="">Seleccione una categoría</option>
<?php foreach ($categorias as $c): ?>
<option value="<?= (int)$c['id'] ?>" <?= (int)($producto['categoria_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>>
<?= e($c['nombre']) ?></option>
<?php endforeach; ?></select></label><br>
<label>Código<br><input name="codigo" maxlength="50" required value="<?= e($producto['codigo'] ?? $_POST['codigo'] ?? '') ?>"></label><br>
<label>Nombre<br><input name="nombre" maxlength="150" required value="<?= e($producto['nombre'] ?? $_POST['nombre'] ?? '') ?>"></label><br>
<label>Precio<br><input type="number" name="precio" min="0" step="0.01" required value="<?= e($producto['precio'] ?? $_POST['precio'] ?? '') ?>"></label><br>
<label>Stock<br><input type="number" name="stock" min="0" step="1" required value="<?= e($producto['stock'] ?? $_POST['stock'] ?? 0) ?>"></label><br>
<label><input type="checkbox" name="estado" <?= !isset($producto) || !empty($producto['estado']) ? 'checked' : '' ?>> Activo</label><br>
<button type="submit">Guardar producto</button> <a href="index.php?mod=productos">Volver</a>
</form><?php footerView(); ?>
