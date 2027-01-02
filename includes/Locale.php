<?php

namespace App\Support;

final class Locale
{
    public static function current(): string
    {
        $header = (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
        foreach (explode(',', $header) as $preference) {
            $language = strtolower(trim(explode(';', $preference)[0]));
            if (str_starts_with($language, 'es')) {
                return 'es';
            }
            if (str_starts_with($language, 'en')) {
                return 'en';
            }
        }
        return 'en';
    }
}
