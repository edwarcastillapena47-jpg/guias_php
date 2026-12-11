<?php
declare(strict_types=1);
require_once __DIR__.'/../app/config/database.php';
require_once __DIR__.'/../app/Models/ProductoModel.php';
require_once __DIR__.'/../app/Models/ProveedorModel.php';
require_once __DIR__.'/../app/Controllers/ProductoController.php';
require_once __DIR__.'/../app/Controllers/ProveedorController.php';
$db=App\Config\Database::connect();
$pc=new App\Controllers\ProductoController(new App\Models\ProductoModel($db),$db);
$vc=new App\Controllers\ProveedorController(new App\Models\ProveedorModel($db));
$r=$_GET['r']??'productos'; $mensaje=''; $producto=null; $productos=[]; $proveedores=[]; $categorias=[]; $asignados=[];
try {
 switch($r) {
 case 'producto_nuevo': $categorias=$pc->categorias();$proveedores=$pc->proveedores();require '../app/Views/layout.php';require '../app/Views/producto_form.php';require '../app/Views/footer.php';exit;
 case 'producto_editar': $id=(int)($_GET['id']??0);$producto=$pc->obtener($id);$categorias=$pc->categorias();$proveedores=$pc->proveedores();$asignados=$pc->asignados($id);require '../app/Views/layout.php';if($producto)require '../app/Views/producto_form.php';else echo 'Producto no encontrado';require '../app/Views/footer.php';exit;
 case 'producto_guardar': if($_SERVER['REQUEST_METHOD']==='POST'){ $id=(int)($_GET['id']??0);if($id){$pc->actualizar($id,$_POST);$mensaje='Producto actualizado.';}else{$pc->registrar($_POST);$mensaje='Producto registrado.';}} $productos=$pc->listar();break;
 case 'producto_eliminar':$pc->eliminar((int)($_GET['id']??0));$mensaje='Producto eliminado.';$productos=$pc->listar();break;
 case 'proveedores':$proveedores=$vc->listar();require '../app/Views/layout.php';require '../app/Views/proveedores.php';require '../app/Views/footer.php';exit;
 case 'proveedor_nuevo':require '../app/Views/layout.php';require '../app/Views/proveedor_form.php';require '../app/Views/footer.php';exit;
 case 'proveedor_guardar':if($_SERVER['REQUEST_METHOD']==='POST')$mensaje=$vc->registrar($_POST);$proveedores=$vc->listar();require '../app/Views/layout.php';require '../app/Views/proveedores.php';require '../app/Views/footer.php';exit;
 case 'proveedor_eliminar':$vc->eliminar((int)($_GET['id']??0));$mensaje='Proveedor desactivado.';$proveedores=$vc->listar();require '../app/Views/layout.php';require '../app/Views/proveedores.php';require '../app/Views/footer.php';exit;
 default:$productos=$pc->listar();
 }
} catch(Throwable $e){http_response_code(400);$mensaje='Error: '.$e->getMessage();$productos=$pc->listar();}
require '../app/Views/layout.php';require '../app/Views/productos.php';require '../app/Views/footer.php';
