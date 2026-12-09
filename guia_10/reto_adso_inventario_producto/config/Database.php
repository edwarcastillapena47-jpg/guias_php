<?php

declare(strict_types=1);

/**
 * Parámetros de conexión centralizados.
 * En producción deben venir de variables de entorno (.env), nunca del repositorio.
 */
return [
    'host'     => 'localhost',
    'dbName'   => 'inventario_adso',
    'user'     => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
];
