<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\ProductoModel;
use PDO;
final class ProductoController {
 public function __construct(private ProductoModel $m,private PDO $db) {}
 private function datos(array $p): array {
  $c=filter_var($p['categoria_id']??null,FILTER_VALIDATE_INT);
  $precio=filter_var($p['precio']??null,FILTER_VALIDATE_FLOAT);
  $stock=filter_var($p['stock']??null,FILTER_VALIDATE_INT);
  $codigo=trim($p['codigo']??''); $nombre=trim($p['nombre']??'');
  if(!$c || $precio===false || $precio<0 || $stock===false || $stock<0 || !$codigo || !$nombre)
   throw new \InvalidArgumentException('Revise los campos obligatorios.');
  return ['categoria_id'=>$c,'codigo'=>$codigo,'nombre'=>$nombre,'precio'=>$precio,'stock'=>$stock];
 }
 public function categorias(): array { return $this->db->query("SELECT id,nombre FROM categorias WHERE estado=1")->fetchAll(); }
 public function proveedores(): array { return $this->db->query("SELECT id,razon_social FROM proveedores WHERE estado=1")->fetchAll(); }
 public function listar(): array { return $this->m->obtenerTodosProductosConProveedoresModel(); }
 public function obtener(int $id): array|false { return $this->m->obtenerProductoPorIdModel($id); }
 public function asignados(int $id): array { return $this->m->obtenerProveedoresAsignadosModel($id); }
 public function registrar(array $p): int { return $this->m->registrarProductoProveedoresModel($this->datos($p),is_array($p['proveedores']??null)?$p['proveedores']:[]); }
 public function actualizar(int $id,array $p): bool { return $this->m->actualizarProductosConProveedoresModel($id,$this->datos($p),is_array($p['proveedores']??null)?$p['proveedores']:[]); }
 public function eliminar(int $id): bool { return $this->m->eliminarProductoModel($id); }
}
