<?php

declare(strict_types=1);

namespace Views;

/** Escapa una salida HTML (prevención de XSS). */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
