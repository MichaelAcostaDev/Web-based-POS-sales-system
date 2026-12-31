<?php

namespace App\Middleware;

use App\Support\Csrf;

final class CsrfMiddleware
{
    public function handle(): bool
    {
        if (in_array(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'), ['POST', 'PUT', 'PATCH', 'DELETE'], true)
            && !Csrf::validate()) {
            http_response_code(419);
            echo '419 CSRF token mismatch';
            return false;
        }
        return true;
    }
}
