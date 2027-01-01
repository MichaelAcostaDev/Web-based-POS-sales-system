<?php

namespace Models;

use App\Core\Database;

final class Compra
{
    public function create(string $companyId, array $data): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id FROM products WHERE id=? AND company_id=?');
            $stmt->execute([$data['product_id'], $companyId]);
            if (!$stmt->fetch()) {
                throw new \RuntimeException('Product is outside the active company.');
            }
            $total = round($data['quantity'] * $data['purchase_price'], 2);
            $stmt = $pdo->prepare("INSERT INTO purchases(company_id,supplier_id,created_by,total,status) VALUES(?,?,?,?, 'accepted') RETURNING id");
            $stmt->execute([$companyId, $data['supplier_id'], $data['created_by'], $total]);
            $purchaseId = $stmt->fetchColumn();
            $stmt = $pdo->prepare('INSERT INTO purchase_items(company_id,purchase_id,product_id,quantity,purchase_price,sale_price) VALUES(?,?,?,?,?,?)');
            $stmt->execute([$companyId, $purchaseId, $data['product_id'], $data['quantity'], $data['purchase_price'], $data['sale_price']]);
            $pdo->prepare('UPDATE products SET stock=stock+?, purchase_price=?, sale_price=? WHERE id=? AND company_id=?')
                ->execute([$data['quantity'], $data['purchase_price'], $data['sale_price'], $data['product_id'], $companyId]);
            $pdo->prepare('INSERT INTO inventory_movements(company_id,product_id,movement_type,quantity_delta,reference_type,reference_id,created_by) VALUES(?,?,?,?,?,?,?)')
                ->execute([$companyId, $data['product_id'], 'purchase', $data['quantity'], 'purchase', $purchaseId, $data['created_by']]);
            $pdo->commit();
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    public function options(string $companyId): array
    {
        $pdo = Database::connection();
        $products = $pdo->prepare('SELECT id,name,stock FROM products WHERE company_id=? AND active=true ORDER BY name');
        $products->execute([$companyId]);
        $suppliers = $pdo->prepare("SELECT id,name FROM people WHERE company_id=? AND kind='supplier' AND active=true ORDER BY name");
        $suppliers->execute([$companyId]);
        $purchases = $pdo->prepare('SELECT id,total,status,created_at FROM purchases WHERE company_id=? ORDER BY created_at DESC LIMIT 50');
        $purchases->execute([$companyId]);
        return [
            'products' => $products->fetchAll(),
            'suppliers' => $suppliers->fetchAll(),
            'purchases' => $purchases->fetchAll(),
        ];
    }
}
