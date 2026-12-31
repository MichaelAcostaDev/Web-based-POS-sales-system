<?php

namespace App\Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;

final class SaleController
{
    public function index(): void
    {
        $data = $this->options();
        View::render('sales/index', ['title' => 'Sales', 'products' => $data['products'], 'customers' => $data['customers'], 'sales' => $data['sales']], 'app');
    }

    public function store(): void
    {
        $companyId = $_SESSION['current_company_id'] ?? null;
        $productId = trim((string) ($_POST['product_id'] ?? ''));
        $customerId = trim((string) ($_POST['customer_id'] ?? '')) ?: null;
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $unitPrice = (float) ($_POST['unit_price'] ?? 0);
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? 'cash'));
        if (!$companyId || $productId === '' || $quantity <= 0 || $unitPrice < 0) {
            Flash::add('danger', 'Invalid sale data.');
            Response::redirect('/sales');
        }
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $product = $pdo->prepare('SELECT id,stock FROM products WHERE id=? AND company_id=? FOR UPDATE');
            $product->execute([$productId, $companyId]);
            $row = $product->fetch();
            if (!$row) {
                throw new \RuntimeException('Product is outside the active company.');
            }
            if ((float) $row['stock'] < $quantity) {
                throw new \RuntimeException('Insufficient stock.');
            }
            $total = round($quantity * $unitPrice, 2);
            $sale = $pdo->prepare('INSERT INTO sales(company_id,customer_id,created_by,total,payment_method,status) VALUES(?,?,?,?,?,\'completed\') RETURNING id');
            $sale->execute([$companyId, $customerId, $_SESSION['auth']['id'] ?? null, $total, $paymentMethod]);
            $saleId = $sale->fetchColumn();
            $item = $pdo->prepare('INSERT INTO sale_items(company_id,sale_id,product_id,quantity,unit_price,subtotal) VALUES(?,?,?,?,?,?)');
            $item->execute([$companyId, $saleId, $productId, $quantity, $unitPrice, $total]);
            $pdo->prepare('UPDATE products SET stock=stock-? WHERE id=? AND company_id=?')
                ->execute([$quantity, $productId, $companyId]);
            $movement = $pdo->prepare('INSERT INTO inventory_movements(company_id,product_id,movement_type,quantity_delta,reference_type,reference_id,created_by) VALUES(?,?,?,?,?,?,?)');
            $movement->execute([$companyId, $productId, 'sale', -$quantity, 'sale', $saleId, $_SESSION['auth']['id'] ?? null]);
            $pdo->commit();
            Flash::add('success', 'Sale registered and inventory updated.');
        } catch (\Throwable $error) {
            $pdo->rollBack();
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/sales');
    }

    private function options(): array
    {
        $companyId = $_SESSION['current_company_id'] ?? null;
        $products = $customers = $sales = [];
        if ($companyId && Database::isConfigured()) {
            try {
                $pdo = Database::connection();
                $stmt = $pdo->prepare('SELECT id,name,stock,sale_price FROM products WHERE company_id=? AND active=true ORDER BY name');
                $stmt->execute([$companyId]);
                $products = $stmt->fetchAll();
                $stmt = $pdo->prepare("SELECT id,name FROM people WHERE company_id=? AND kind='customer' AND active=true ORDER BY name");
                $stmt->execute([$companyId]);
                $customers = $stmt->fetchAll();
                $stmt = $pdo->prepare('SELECT id,total,status,payment_method,created_at FROM sales WHERE company_id=? ORDER BY created_at DESC LIMIT 50');
                $stmt->execute([$companyId]);
                $sales = $stmt->fetchAll();
            } catch (\Throwable) {}
        }
        return compact('products', 'customers', 'sales');
    }
}
