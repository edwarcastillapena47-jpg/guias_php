<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/CategoriaModel.php';

final class ProductoController
{
    private ProductoModel $productos;
    private CategoriaModel $categorias;
    public function __construct()
    {
        $this->productos = new ProductoModel();
        $this->categorias = new CategoriaModel();
    }

    public function listar(): void
    {
        $productos = $this->productos->listarConCategoria();
        require __DIR__ . '/../views/productos/listado.php';
    }

    public function formulario(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
        $producto = $id ? $this->productos->obtenerPorId($id) : null;
        if ($id && !$producto) { header('Location: index.php?mod=productos'); exit; }
        $categorias = $this->categorias->obtenerTodas();
        require __DIR__ . '/../views/productos/formulario.php';
    }

    public function guardar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $data = [
            'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT) ?: 0,
            'codigo' => trim((string)($_POST['codigo'] ?? '')),
            'nombre' => trim((string)($_POST['nombre'] ?? '')),
            'precio' => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT),
            'stock' => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT),
            'estado' => isset($_POST['estado']) ? 1 : 0,
        ];
        if ($data['categoria_id'] < 1 || $data['codigo'] === '' || $data['nombre'] === ''
            || $data['precio'] === false || $data['precio'] === null || $data['precio'] < 0
            || $data['stock'] === false || $data['stock'] === null || $data['stock'] < 0) {
            $error = 'Revise los campos: todos son obligatorios y precio/stock no pueden ser negativos.';
            $categorias = $this->categorias->obtenerTodas();
            $producto = $id ? $this->productos->obtenerPorId($id) : null;
            require __DIR__ . '/../views/productos/formulario.php';
            return;
        }
        try {
            if ($id) $this->productos->actualizar($id, $data);
            else $this->productos->crear($data);
            header('Location: index.php?mod=productos&msg=guardado'); exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'El código ya existe o la categoría seleccionada no es válida.'
                : 'No fue posible guardar el producto.';
            $categorias = $this->categorias->obtenerTodas();
            $producto = $id ? $this->productos->obtenerPorId($id) : null;
            require __DIR__ . '/../views/productos/formulario.php';
        }
    }

    public function eliminar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $this->productos->eliminar($id);
        header('Location: index.php?mod=productos&msg=eliminado'); exit;
    }
}
