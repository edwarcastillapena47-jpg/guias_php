<?php
declare(strict_types=1);

final class MVCController
{
    public function plantilla(): void
    {
        require __DIR__ . '/../views/template.php';
    }

    public function enlacesPaginasController(): void
    {
        $accion = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'index';

        $ruta = EnlacesPaginas::enlacesPaginasModel($accion);
        require __DIR__ . '/../' . $ruta;
    }
}
