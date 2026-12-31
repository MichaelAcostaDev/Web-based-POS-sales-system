<?php

declare(strict_types=1);

function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
