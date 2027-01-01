<?php

namespace Models;

use App\Core\Database;

final class Producto
{
    public function list(string $companyId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.company_id=? ORDER BY p.name'
        );
        $stmt->execute([$companyId]);
        return $stmt->fetchAll();
    }

    public function create(string $companyId, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO products(company_id,category_id,name,sku,purchase_price,sale_price,stock,image_path) VALUES(?,?,?,?,?,?,?,?)'
        );
        $stmt->execute([
            $companyId,
            $data['category_id'] ?: null,
            $data['name'],
            $data['sku'] ?: null,
            $data['purchase_price'],
            $data['sale_price'],
            $data['stock'],
            $data['image_path'] ?? null,
        ]);
    }

    public function options(string $companyId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT id,name FROM categories WHERE company_id=? AND active=true ORDER BY name');
        $stmt->execute([$companyId]);
        return $stmt->fetchAll();
    }
}
