<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;

class FormularioController
{
    private const MENSAJES = [
        'duplicado' => 'El usuario o el correo ya se encuentran registrados.',
        'invalido'  => 'Verifique los datos: usuario (3-50 caracteres alfanuméricos), correo válido y contraseña de mínimo 8 caracteres.',
        'error'     => 'Error al registrar el usuario. Intente más tarde.',
    ];

    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = (string) ($_GET['action'] ?? 'index');
        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }

    /**
     * Se ejecuta en index.php ANTES de enviar HTML, para que header() funcione
     * (evita "headers already sent") y se pueda aplicar el patrón PRG.
     */
    public function procesarPeticion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'registro') {
            self::registrarUsuarioController();
        }
    }

    public static function registrarUsuarioController(): void
    {
        // 1. Captura y desinfección
        $usuario  = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW); // la clave no se altera

        // 2. Validación
        $usuarioValido = preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $usuario) === 1;
        $emailValido   = filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strlen($email) <= 100;
        $claveValida   = strlen($password) >= 8;

        if (!$usuarioValido || !$emailValido || !$claveValida) {
            self::redirigir('index.php?action=registro&estado=invalido');
        }

        // 3. Hash irreversible de la contraseña
        $datos = [
            'usuario'  => $usuario,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // 4. Persistencia
        $resultado = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        // 5. Patrón PRG: POST -> Redirect -> GET
        if ($resultado === 'ok') {
            self::redirigir('index.php?action=ok');
        }
        self::redirigir('index.php?action=registro&estado=' . $resultado);
    }

    /**
     * Devuelve el mensaje de estado (solo claves conocidas) para mostrarlo en la vista.
     */
    public static function mensajeEstado(): ?string
    {
        $estado = (string) ($_GET['estado'] ?? '');
        return self::MENSAJES[$estado] ?? null;
    }

    private static function redirigir(string $url): never
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
