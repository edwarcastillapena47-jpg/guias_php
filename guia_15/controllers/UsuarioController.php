<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    public static function registrarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['usuario'])) {
            return;
        }

        $usuario  = trim($_POST['usuario'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if ($usuario === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            echo '<div class="msg error">Datos inválidos (contraseña mínimo 6 caracteres).</div>';
            return;
        }

        $model = new UsuarioModel();

        if ($model->obtenerPorEmail($email)) {
            echo '<div class="msg error">El correo ya está registrado.</div>';
            return;
        }

        $ok = $model->registrarUsuarioModel([
            'usuario'  => $usuario,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        echo $ok
            ? '<div class="msg ok">Usuario registrado correctamente.</div>'
            : '<div class="msg error">Error al registrar el usuario.</div>';
    }

    public static function listarUsuarios(): array
    {
        return (new UsuarioModel())->obtenerTodosUsuarios();
    }

    // Método para obtener un Usuario Por su Id
    public static function obtenerUsuarioPorId(int $id): array|false
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerUsuarioPorId($id);
    }

    // Método para ejecutar la actualización de un usuario
    public static function actualizarUsuario(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
            return;
        }

        $id = (int) $_POST['id'];
        $datos = [
            'usuario' => trim($_POST['usuario'] ?? ''),
            'email'   => trim($_POST['email'] ?? ''),
        ];

        if ($id <= 0 || $datos['usuario'] === '' || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            echo '<div class="msg error">Datos inválidos.</div>';
            return;
        }

        $usuarioModel = new UsuarioModel();
        $respuesta = $usuarioModel->actualizarUsuario($id, $datos);

        if ($respuesta) {
            echo '<div class="msg ok">Usuario actualizado correctamente.</div>';
        } else {
            echo '<div class="msg error">Error al actualizar el usuario</div>';
        }
    }

    // Método para eliminar un usuario (borrado lógico)
    public static function eliminarUsuario(int $id): bool
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->eliminarUsuario($id);
    }
}
