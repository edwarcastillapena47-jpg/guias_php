<?php
declare(strict_types=1);
namespace App\Models;
use PDO;
use Throwable;
final class ProductoModel {
 public function __construct(private PDO $db) {}
 private function ids(array $ids): array {
  return array_values(array_unique(array_filter(array_map('intval',$ids),fn($v)=>$v>0)));
 }
 public function registrarProductoProveedoresModel(array $d,array $proveedores): int {
  try {
   $this->db->beginTransaction();
   $s=$this->db->prepare("INSERT INTO productos(categoria_id,codigo,nombre,precio,stock) VALUES(:c,:co,:n,:p,:s)");
   $s->execute([':c'=>$d['categoria_id'],':co'=>$d['codigo'],':n'=>$d['nombre'],':p'=>$d['precio'],':s'=>$d['stock']]);
   $id=(int)$this->db->lastInsertId();
   $p=$this->db->prepare("INSERT INTO producto_proveedor(producto_id,proveedor_id) VALUES(:id,:pr)");
   foreach($this->ids($proveedores) as $pr) $p->execute([':id'=>$id,':pr'=>$pr]);
   $this->db->commit(); return $id;
  } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
 }
 public function obtenerTodosProductosConProveedoresModel(): array {
  $sql="SELECT p.id,p.codigo,p.nombre,p.precio,p.stock,c.nombre categoria,
  GROUP_CONCAT(pr.razon_social ORDER BY pr.razon_social SEPARATOR ', ') proveedores
  FROM productos p INNER JOIN categorias c ON c.id=p.categoria_id
  LEFT JOIN producto_proveedor pp ON pp.producto_id=p.id
  LEFT JOIN proveedores pr ON pr.id=pp.proveedor_id AND pr.estado=1
  WHERE p.estado=1 GROUP BY p.id,p.codigo,p.nombre,p.precio,p.stock,c.nombre ORDER BY p.nombre";
  return $this->db->query($sql)->fetchAll();
 }
 public function obtenerProductoPorIdModel(int $id): array|false {
  $s=$this->db->prepare("SELECT * FROM productos WHERE id=:id AND estado=1");
  $s->execute([':id'=>$id]); return $s->fetch();
 }
 public function obtenerProveedoresAsignadosModel(int $id): array {
  $s=$this->db->prepare("SELECT proveedor_id FROM producto_proveedor WHERE producto_id=:id");
  $s->execute([':id'=>$id]); return array_map('intval',array_column($s->fetchAll(),'proveedor_id'));
 }
 public function actualizarProductosConProveedoresModel(int $id,array $d,array $proveedores): bool {
  try {
   $this->db->beginTransaction();
   $s=$this->db->prepare("UPDATE productos SET categoria_id=:c,codigo=:co,nombre=:n,precio=:p,stock=:s WHERE id=:id");
   $s->execute([':c'=>$d['categoria_id'],':co'=>$d['codigo'],':n'=>$d['nombre'],':p'=>$d['precio'],':s'=>$d['stock'],':id'=>$id]);
   $del=$this->db->prepare("DELETE FROM producto_proveedor WHERE producto_id=:id"); $del->execute([':id'=>$id]);
   $ins=$this->db->prepare("INSERT INTO producto_proveedor(producto_id,proveedor_id) VALUES(:id,:pr)");
   foreach($this->ids($proveedores) as $pr) $ins->execute([':id'=>$id,':pr'=>$pr]);
   $this->db->commit(); return true;
  } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
 }
 public function listarProductosConCategoriasModel(): array {
  return $this->db->query("SELECT p.*,c.nombre categoria FROM productos p INNER JOIN categorias c ON c.id=p.categoria_id WHERE p.estado=1")->fetchAll();
 }
 public function eliminarProductoModel(int $id): bool {
  $s=$this->db->prepare("DELETE FROM productos WHERE id=:id"); return $s->execute([':id'=>$id]);
 }
}
