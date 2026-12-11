<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\ProveedorModel;
final class ProveedorController {
 public function __construct(private ProveedorModel $m) {}
 public function registrar(array $p): string {
  $nit=trim($p['nit']??''); $razon=trim($p['razon_social']??'');
  if($nit===''||$razon==='') return 'NIT y razón social son obligatorios.';
  $this->m->registrar(['nit'=>$nit,'razon_social'=>$razon,'telefono'=>trim($p['telefono']??''),'email'=>trim($p['email']??'')]);
  return 'Proveedor registrado correctamente.';
 }
 public function listar(): array { return $this->m->listar(); }
 public function eliminar(int $id): void { $this->m->eliminar($id); }
}
