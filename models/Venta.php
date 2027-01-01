<?php

namespace Models;

use App\Core\Database;

final class Venta
{
    public function create(string $companyId, array $data): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id,stock FROM products WHERE id=? AND company_id=? FOR UPDATE');
            $stmt->execute([$data['product_id'], $companyId]);
            $product = $stmt->fetch();
            if (!$product) {
                throw new \RuntimeException('Product is outside the active company.');
            }
            if ((float) $product['stock'] < $data['quantity']) {
                throw new \RuntimeException('Insufficient stock.');
            }
            $total = round($data['quantity'] * $data['unit_price'], 2);
            $stmt = $pdo->prepare("INSERT INTO sales(company_id,customer_id,created_by,total,payment_method,status) VALUES(?,?,?,?,?, 'completed') RETURNING id");
            $stmt->execute([$companyId, $data['customer_id'], $data['created_by'], $total, $data['payment_method']]);
            $saleId = $stmt->fetchColumn();
            $pdo->prepare('INSERT INTO sale_items(company_id,sale_id,product_id,quantity,unit_price,subtotal) VALUES(?,?,?,?,?,?)')
                ->execute([$companyId, $saleId, $data['product_id'], $data['quantity'], $data['unit_price'], $total]);
            $pdo->prepare('UPDATE products SET stock=stock-? WHERE id=? AND company_id=?')
                ->execute([$data['quantity'], $data['product_id'], $companyId]);
            $pdo->prepare('INSERT INTO inventory_movements(company_id,product_id,movement_type,quantity_delta,reference_type,reference_id,created_by) VALUES(?,?,?,?,?,?,?)')
                ->execute([$companyId, $data['product_id'], 'sale', -$data['quantity'], 'sale', $saleId, $data['created_by']]);
            $pdo->commit();
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    public function options(string $companyId): array
    {
        $pdo = Database::connection();
        $products = $pdo->prepare('SELECT id,name,stock,sale_price FROM products WHERE company_id=? AND active=true ORDER BY name');
        $products->execute([$companyId]);
        $customers = $pdo->prepare("SELECT id,name FROM people WHERE company_id=? AND kind='customer' AND active=true ORDER BY name");
        $customers->execute([$companyId]);
        $sales = $pdo->prepare('SELECT id,total,status,payment_method,created_at FROM sales WHERE company_id=? ORDER BY created_at DESC LIMIT 50');
        $sales->execute([$companyId]);
        return [
            'products' => $products->fetchAll(),
            'customers' => $customers->fetchAll(),
            'sales' => $sales->fetchAll(),
        ];
    }
}
