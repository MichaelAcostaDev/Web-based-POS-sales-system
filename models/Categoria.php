<?php

namespace Models;

use App\Core\Database;

final class Categoria
{
    public function list(string $companyId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, name, description, active FROM categories WHERE company_id=? ORDER BY name'
        );
        $stmt->execute([$companyId]);
        return $stmt->fetchAll();
    }

    public function create(string $companyId, string $name, string $description = ''): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO categories(company_id,name,description) VALUES(?,?,?)'
        );
        $stmt->execute([$companyId, $name, $description]);
    }

    public function delete(string $companyId, string $id): void
    {
        $stmt = Database::connection()->prepare(
            'DELETE FROM categories WHERE id=? AND company_id=?'
        );
        $stmt->execute([$id, $companyId]);
    }
}
