<?php
declare(strict_types=1);

final class EmpresaController
{
    public function __construct(private Empresa $modelo) {}

    public function index(): void
    {
        $empresas = $this->modelo->obtenerTodas();
        require __DIR__ . '/../views/empresas/index.php';
    }

    public function crear(): void
    {
        $errores = [];
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim((string)($_POST['nombre'] ?? ''));
            $nit = trim((string)($_POST['nit'] ?? ''));
            $correo = trim((string)($_POST['correo'] ?? ''));
            $telefono = trim((string)($_POST['telefono'] ?? ''));
            $direccion = trim((string)($_POST['direccion'] ?? ''));

            if ($nombre === '' || mb_strlen($nombre) > 120) {
                $errores[] = 'El nombre es obligatorio y no debe superar 120 caracteres.';
            }
            if ($nit === '' || mb_strlen($nit) > 30) {
                $errores[] = 'El NIT es obligatorio y no debe superar 30 caracteres.';
            }
            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'Ingrese un correo electrónico válido.';
            }
            if ($telefono === '' || mb_strlen($telefono) > 30) {
                $errores[] = 'Ingrese un teléfono válido.';
            }
            if ($direccion === '' || mb_strlen($direccion) > 180) {
                $errores[] = 'La dirección es obligatoria.';
            }

            if (!$errores) {
                try {
                    $this->modelo->crear(compact('nombre', 'nit', 'correo', 'telefono', 'direccion'));
                    header('Location: index.php?accion=listar&creado=1');
                    exit;
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errores[] = 'No fue posible guardar la empresa. Verifique que el NIT no esté registrado.';
                }
            }
        }

        require __DIR__ . '/../views/empresas/create.php';
    }
}
