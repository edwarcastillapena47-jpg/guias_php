<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class ProductoModel extends Conexion
{
    /**
     * @param array $datos codigo, nombre, descripcion, precio (string decimal), stock (int)
     * @return string 'ok' | 'duplicado' | 'error'
     */
    public static function registrarProductoModel(array $datos): string
    {
        try {
            $pdo = (new self())->conectar();
            if ($pdo === null) {
                return 'error';
            }

            $stmt = $pdo->prepare(
                'INSERT INTO productos (codigo, nombre, descripcion, precio, stock)
                 VALUES (:codigo, :nombre, :descripcion, :precio, :stock)'
            );

            $codigo      = (string) $datos['codigo'];
            $nombre      = (string) $datos['nombre'];
            $descripcion = (string) $datos['descripcion'];
            $precio      = (string) $datos['precio'];
            $stock       = (int) $datos['stock'];

            $stmt->bindParam(':codigo', $codigo, PDO::PARAM_STR);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
            $stmt->bindParam(':precio', $precio, PDO::PARAM_STR);
            $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);

            return $stmt->execute() ? 'ok' : 'error';
        } catch (PDOException $e) {
            error_log('ProductoModel::registrarProductoModel - ' . $e->getMessage());
            return $e->getCode() === '23000' ? 'duplicado' : 'error';
        }
    }
}
