<?php
declare(strict_types=1);

namespace Views;

/** Escapa texto para mostrarlo dentro de HTML. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
