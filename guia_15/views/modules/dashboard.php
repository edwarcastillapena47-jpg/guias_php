<?php

declare(strict_types=1);

use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();
?>
<h2>Dashboard</h2>
<p>Bienvenido, <?= e((string) ($_SESSION['usuario_nombre'] ?? '')) ?>.</p>
