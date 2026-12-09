<?php
declare(strict_types=1);

final class Empresa
{
    public function __construct(private PDO $db) {}

    public function crear(array $datos): bool
    {
        $sql = 'INSERT INTO empresas (nombre, nit, correo, telefono, direccion)
                VALUES (:nombre, :nit, :correo, :telefono, :direccion)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':nit' => $datos['nit'],
            ':correo' => $datos['correo'],
            ':telefono' => $datos['telefono'],
            ':direccion' => $datos['direccion'],
        ]);
    }

    public function obtenerTodas(): array
    {
        $stmt = $this->db->query(
            'SELECT id, nombre, nit, correo, telefono, direccion, created_at
             FROM empresas ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }
}
