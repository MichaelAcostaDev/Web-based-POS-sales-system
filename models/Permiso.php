<?php

namespace Models;

use App\Core\Database;

final class Permiso
{
    public function updateRole(string $companyId, string $authUserId, string $role): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE memberships SET role=? WHERE company_id=? AND auth_user_id=?'
        );
        $stmt->execute([$role, $companyId, $authUserId]);
    }
}
