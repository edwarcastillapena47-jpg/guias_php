-- Mostrar productos con el nombre legible de su categoría.
SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre AS categoria
FROM productos AS p
INNER JOIN categorias AS c ON p.categoria_id = c.id
ORDER BY p.id DESC;

-- LEFT JOIN muestra también categorías que todavía no tienen productos.
SELECT c.id, c.nombre, p.id AS producto_id, p.nombre AS producto
FROM categorias AS c
LEFT JOIN productos AS p ON p.categoria_id = c.id
ORDER BY c.nombre;
