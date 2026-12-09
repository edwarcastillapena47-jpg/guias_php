<?php
declare(strict_types=1);
require_once __DIR__ . '/../models/CategoriaModel.php';

final class CategoriaController
{
    private CategoriaModel $model;
    public function __construct() { $this->model = new CategoriaModel(); }

    public function listar(): void
    {
        $categorias = $this->model->obtenerTodas();
        require __DIR__ . '/../views/categorias/listado.php';
    }

    public function guardar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $descripcion = trim((string)($_POST['descripcion'] ?? ''));
        $estado = isset($_POST['estado']) ? 1 : 0;
        if ($nombre === '' || mb_strlen($nombre) > 100) {
            $error = 'El nombre es obligatorio y debe tener máximo 100 caracteres.';
            $categorias = $this->model->obtenerTodas();
            require __DIR__ . '/../views/categorias/listado.php';
            return;
        }
        try {
            if ($id > 0) $this->model->actualizar($id, $nombre, $descripcion ?: null, $estado);
            else $this->model->crear($nombre, $descripcion ?: null);
            header('Location: index.php?mod=categorias&msg=guardado'); exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'Ya existe una categoría con ese nombre.'
                : 'No fue posible guardar la categoría.';
            $categorias = $this->model->obtenerTodas();
            require __DIR__ . '/../views/categorias/listado.php';
        }
    }

    public function editar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
        $categoria = $this->model->obtenerPorId($id);
        if (!$categoria) { header('Location: index.php?mod=categorias'); exit; }
        $categorias = $this->model->obtenerTodas();
        require __DIR__ . '/../views/categorias/listado.php';
    }

    public function eliminar(): void
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        try {
            $this->model->eliminar($id);
            header('Location: index.php?mod=categorias&msg=eliminado'); exit;
        } catch (PDOException $e) {
            header('Location: index.php?mod=categorias&error=relacion'); exit;
        }
    }
}
