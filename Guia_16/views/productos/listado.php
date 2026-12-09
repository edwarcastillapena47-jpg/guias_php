<?php require __DIR__ . '/../helpers.php'; headerView('Listado de productos'); ?>
<?php if (isset($_GET['msg'])): ?><p class="ok">Operación realizada correctamente.</p><?php endif; ?>
<p><a href="index.php?mod=productos&accion=crear">Registrar producto</a></p>
<table><thead><tr><th>ID</th><th>Código</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($productos as $p): ?><tr>
<td><?= (int)$p['id'] ?></td><td><?= e($p['codigo']) ?></td><td><?= e($p['nombre']) ?></td>
<td><?= e($p['categoria']) ?></td><td>$<?= number_format((float)$p['precio'],2) ?></td>
<td><?= (int)$p['stock'] ?></td><td><?= $p['estado'] ? 'Activo' : 'Inactivo' ?></td><td>
<a href="index.php?mod=productos&accion=editar&id=<?= (int)$p['id'] ?>">Editar</a>
<form class="inline" method="post" action="index.php?mod=productos&accion=eliminar" onsubmit="return confirm('¿Eliminar producto?')">
<input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button>Eliminar</button></form>
</td></tr><?php endforeach; ?>
</tbody></table><?php footerView(); ?>
