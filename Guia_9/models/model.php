<?php
declare(strict_types=1);

final class EnlacesPaginas
{
    /**
     * Retorna únicamente rutas internas incluidas en la lista blanca.
     */
    public static function enlacesPaginasModel(string $enlace): string
    {
        return match ($enlace) {
            'nosotros', 'servicios', 'contactenos'
                => 'views/modules/' . $enlace . '.php',
            'index', 'inicio'
                => 'views/modules/inicio.php',
            default
                => 'views/modules/inicio.php',
        };
    }
}
