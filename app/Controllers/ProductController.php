<?php

namespace App\Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;

final class ProductController
{
    public function index(): void
    {
        $products = [];
        $categories = [];
        if (Database::isConfigured()) {
            try {
                $pdo = Database::connection();
                $companyId = $_SESSION['current_company_id'] ?? null;
                if ($companyId) {
                    $stmt = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.company_id=? ORDER BY p.name');
                    $stmt->execute([$companyId]);
                    $products = $stmt->fetchAll();
                    $stmt = $pdo->prepare('SELECT id,name FROM categories WHERE company_id=? AND active=true ORDER BY name');
                    $stmt->execute([$companyId]);
                    $categories = $stmt->fetchAll();
                }
            } catch (\Throwable) {}
        }
        View::render('products/index', ['title' => 'Products', 'products' => $products, 'categories' => $categories]);
    }

    public function store(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $sku = trim((string) ($_POST['sku'] ?? ''));
        $categoryId = trim((string) ($_POST['category_id'] ?? ''));
        $purchasePrice = (float) ($_POST['purchase_price'] ?? 0);
        $salePrice = (float) ($_POST['sale_price'] ?? 0);
        $stock = (float) ($_POST['stock'] ?? 0);

        if ($name === '' || $salePrice < 0 || $stock < 0) {
            Flash::add('danger', 'Name and valid prices/stock are required.');
            Response::redirect('/products');
        }
        try {
            $pdo = Database::connection();
            $companyId = $_SESSION['current_company_id'] ?? null;
            if (!$companyId) {
                throw new \RuntimeException('No active company');
            }
            $stmt = $pdo->prepare('INSERT INTO products(company_id,category_id,name,sku,purchase_price,sale_price,stock) VALUES(?,?,?,?,?,?,?)');
            $stmt->execute([$companyId, $categoryId ?: null, $name, $sku ?: null, $purchasePrice, $salePrice, $stock]);
            Flash::add('success', 'Product created.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/products');
    }
}
