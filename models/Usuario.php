<?php

namespace Models;

use App\Core\Database;

final class Usuario
{
    public function memberships(string $companyId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT auth_user_id, role, permissions, created_at FROM memberships WHERE company_id=? ORDER BY created_at'
        );
        $stmt->execute([$companyId]);
        return $stmt->fetchAll();
    }
}
