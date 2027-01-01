<?php

namespace Controllers;

use App\Core\Database;
use App\Support\View;
use Models\Usuario;

final class UserController
{
    public function index(): void
    {
        $users = [];
        $companyId = $_SESSION['current_company_id'] ?? null;
        if ($companyId && Database::isConfigured()) {
            try {
                $users = (new Usuario())->memberships($companyId);
            } catch (\Throwable) {}
        }
        View::render('users/index', ['title' => 'Users and roles', 'users' => $users]);
    }
}
