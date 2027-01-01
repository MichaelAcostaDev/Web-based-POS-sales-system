<?php

namespace Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;
use Models\Producto;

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
                    $model = new Producto();
                    $products = $model->list($companyId);
                    $categories = $model->options($companyId);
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
            $companyId = $_SESSION['current_company_id'] ?? null;
            if (!$companyId) {
                throw new \RuntimeException('No active company');
            }
            (new Producto())->create($companyId, [
                'category_id' => $categoryId,
                'name' => $name,
                'sku' => $sku,
                'purchase_price' => $purchasePrice,
                'sale_price' => $salePrice,
                'stock' => $stock,
            ]);
            Flash::add('success', 'Product created.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/products');
    }
}
