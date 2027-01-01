<?php

namespace App\Middleware;

final class DemoMiddleware
{
    public function handle(): bool
    {
        $_SESSION['demo_mode'] = true;
        $_SESSION['demo_company_id'] = '00000000-0000-4000-8000-000000000001';
        return true;
    }
}
