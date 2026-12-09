<?php require __DIR__ . '/../helpers.php'; headerView('Administración de categorías'); ?>
<?php if (!empty($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<?php if (isset($_GET['error'])): ?><p class="error">No se puede eliminar: existen productos asociados a esta categoría.</p><?php endif; ?>
<?php if (isset($_GET['msg'])): ?><p class="ok">Operación realizada correctamente.</p><?php endif; ?>
<h2><?= isset($categoria) ? 'Editar categoría' : 'Nueva categoría' ?></h2>
<form method="post" action="index.php?mod=categorias&accion=guardar">
<input type="hidden" name="id" value="<?= e($categoria['id'] ?? '') ?>">
<label>Nombre<br><input name="nombre" maxlength="100" required value="<?= e($categoria['nombre'] ?? '') ?>"></label><br>
<label>Descripción<br><textarea name="descripcion"><?= e($categoria['descripcion'] ?? '') ?></textarea></label><br>
<label><input type="checkbox" name="estado" <?= !isset($categoria) || !empty($categoria['estado']) ? 'checked' : '' ?>> Activa</label><br>
<button type="submit">Guardar categoría</button>
<a href="index.php?mod=categorias">Cancelar</a></form>
<h2>Categorías registradas</h2>
<table><thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($categorias as $c): ?><tr>
<td><?= (int)$c['id'] ?></td><td><?= e($c['nombre']) ?></td><td><?= e($c['descripcion']) ?></td>
<td><?= $c['estado'] ? 'Activa' : 'Inactiva' ?></td><td>
<a href="index.php?mod=categorias&accion=editar&id=<?= (int)$c['id'] ?>">Editar</a>
<form class="inline" method="post" action="index.php?mod=categorias&accion=eliminar" onsubmit="return confirm('¿Eliminar categoría?')">
<input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button>Eliminar</button></form>
</td></tr><?php endforeach; ?>
</tbody></table><?php footerView(); ?>
