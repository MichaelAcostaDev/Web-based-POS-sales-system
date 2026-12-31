<?php

namespace App\Middleware;

use App\Support\Response;

final class AuthMiddleware
{
    public function handle(): bool
    {
        if (empty($_SESSION['auth'])) {
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'] ?? '/dashboard';
            Response::redirect('/login');
        }
        return true;
    }
}
