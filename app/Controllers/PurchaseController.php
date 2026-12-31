<?php

namespace App\Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;

final class PurchaseController
{
    public function index(): void
    {
        $data = $this->options();
        View::render('purchases/index', ['title' => 'Purchases', 'products' => $data['products'], 'suppliers' => $data['suppliers'], 'purchases' => $data['purchases']], 'app');
    }

    public function store(): void
    {
        $companyId = $_SESSION['current_company_id'] ?? null;
        $productId = trim((string) ($_POST['product_id'] ?? ''));
        $supplierId = trim((string) ($_POST['supplier_id'] ?? '')) ?: null;
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $purchasePrice = (float) ($_POST['purchase_price'] ?? 0);
        $salePrice = (float) ($_POST['sale_price'] ?? 0);
        if (!$companyId || $productId === '' || $quantity <= 0 || $purchasePrice < 0 || $salePrice < 0) {
            Flash::add('danger', 'Invalid purchase data.');
            Response::redirect('/purchases');
        }
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $product = $pdo->prepare('SELECT id FROM products WHERE id=? AND company_id=?');
            $product->execute([$productId, $companyId]);
            if (!$product->fetch()) {
                throw new \RuntimeException('Product is outside the active company.');
            }
            $total = round($quantity * $purchasePrice, 2);
            $purchase = $pdo->prepare('INSERT INTO purchases(company_id,supplier_id,created_by,total,status) VALUES(?,?,?,?,\'accepted\') RETURNING id');
            $purchase->execute([$companyId, $supplierId, $_SESSION['auth']['id'] ?? null, $total]);
            $purchaseId = $purchase->fetchColumn();
            $item = $pdo->prepare('INSERT INTO purchase_items(company_id,purchase_id,product_id,quantity,purchase_price,sale_price) VALUES(?,?,?,?,?,?)');
            $item->execute([$companyId, $purchaseId, $productId, $quantity, $purchasePrice, $salePrice]);
            $pdo->prepare('UPDATE products SET stock=stock+?, purchase_price=?, sale_price=? WHERE id=? AND company_id=?')
                ->execute([$quantity, $purchasePrice, $salePrice, $productId, $companyId]);
            $movement = $pdo->prepare('INSERT INTO inventory_movements(company_id,product_id,movement_type,quantity_delta,reference_type,reference_id,created_by) VALUES(?,?,?,?,?,?,?)');
            $movement->execute([$companyId, $productId, 'purchase', $quantity, 'purchase', $purchaseId, $_SESSION['auth']['id'] ?? null]);
            $pdo->commit();
            Flash::add('success', 'Purchase registered and inventory updated.');
        } catch (\Throwable $error) {
            $pdo->rollBack();
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/purchases');
    }

    private function options(): array
    {
        $companyId = $_SESSION['current_company_id'] ?? null;
        $products = $suppliers = $purchases = [];
        if ($companyId && Database::isConfigured()) {
            try {
                $pdo = Database::connection();
                $stmt = $pdo->prepare('SELECT id,name,stock FROM products WHERE company_id=? AND active=true ORDER BY name');
                $stmt->execute([$companyId]);
                $products = $stmt->fetchAll();
                $stmt = $pdo->prepare("SELECT id,name FROM people WHERE company_id=? AND kind='supplier' AND active=true ORDER BY name");
                $stmt->execute([$companyId]);
                $suppliers = $stmt->fetchAll();
                $stmt = $pdo->prepare('SELECT id,total,status,created_at FROM purchases WHERE company_id=? ORDER BY created_at DESC LIMIT 50');
                $stmt->execute([$companyId]);
                $purchases = $stmt->fetchAll();
            } catch (\Throwable) {}
        }
        return compact('products', 'suppliers', 'purchases');
    }
}
