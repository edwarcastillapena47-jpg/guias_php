<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Database.php';

final class ProductoModel
{
    private PDO $db;
    public function __construct() { $this->db = Database::conectar(); }

    public function listarConCategoria(): array
    {
        $sql = 'SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, p.estado,
                       p.categoria_id, c.nombre AS categoria
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id
                ORDER BY p.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $q = $this->db->prepare('SELECT * FROM productos WHERE id=:id');
        $q->execute(['id' => $id]);
        return $q->fetch();
    }

    public function crear(array $d): bool
    {
        $q = $this->db->prepare(
            'INSERT INTO productos (categoria_id,codigo,nombre,precio,stock,estado)
             VALUES (:categoria_id,:codigo,:nombre,:precio,:stock,:estado)'
        );
        return $q->execute($d);
    }

    public function actualizar(int $id, array $d): bool
    {
        $d['id'] = $id;
        $q = $this->db->prepare(
            'UPDATE productos SET categoria_id=:categoria_id, codigo=:codigo,
             nombre=:nombre, precio=:precio, stock=:stock, estado=:estado WHERE id=:id'
        );
        return $q->execute($d);
    }

    public function eliminar(int $id): bool
    {
        $q = $this->db->prepare('DELETE FROM productos WHERE id=:id');
        return $q->execute(['id' => $id]);
    }
}
