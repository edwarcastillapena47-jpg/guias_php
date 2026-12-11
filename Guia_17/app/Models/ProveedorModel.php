<?php
declare(strict_types=1);
namespace App\Models;
use PDO;
final class ProveedorModel {
 public function __construct(private PDO $db) {}
 public function listar(): array {
  return $this->db->query("SELECT id,nit,razon_social,telefono,email FROM proveedores WHERE estado=1 ORDER BY razon_social")->fetchAll();
 }
 public function registrar(array $d): bool {
  $s=$this->db->prepare("INSERT INTO proveedores(nit,razon_social,telefono,email) VALUES(:n,:r,:t,:e)");
  return $s->execute([':n'=>$d['nit'],':r'=>$d['razon_social'],':t'=>$d['telefono'],':e'=>$d['email']]);
 }
 public function eliminar(int $id): bool {
  $s=$this->db->prepare("UPDATE proveedores SET estado=0 WHERE id=:id");
  return $s->execute([':id'=>$id]);
 }
}
