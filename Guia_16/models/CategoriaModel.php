<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Database.php';

final class CategoriaModel
{
    private PDO $db;
    public function __construct() { $this->db = Database::conectar(); }

    public function obtenerTodas(): array
    {
        return $this->db->query(
            'SELECT id, nombre, descripcion, estado, created_at FROM categorias ORDER BY nombre'
        )->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $q = $this->db->prepare('SELECT * FROM categorias WHERE id = :id');
        $q->execute(['id' => $id]);
        return $q->fetch();
    }

    public function crear(string $nombre, ?string $descripcion): bool
    {
        $q = $this->db->prepare(
            'INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)'
        );
        return $q->execute(['nombre' => $nombre, 'descripcion' => $descripcion]);
    }

    public function actualizar(int $id, string $nombre, ?string $descripcion, int $estado): bool
    {
        $q = $this->db->prepare(
            'UPDATE categorias SET nombre=:nombre, descripcion=:descripcion, estado=:estado WHERE id=:id'
        );
        return $q->execute([
            'nombre' => $nombre, 'descripcion' => $descripcion,
            'estado' => $estado, 'id' => $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $q = $this->db->prepare('DELETE FROM categorias WHERE id=:id');
        return $q->execute(['id' => $id]);
    }
}
