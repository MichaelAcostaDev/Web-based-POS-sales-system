<?php

namespace Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;
use Models\Compra;

final class PurchaseController
{
    public function index(): void
    {
        $data = ['products' => [], 'suppliers' => [], 'purchases' => []];
        $companyId = $_SESSION['current_company_id'] ?? null;
        if ($companyId && Database::isConfigured()) {
            try {
                $data = (new Compra())->options($companyId);
            } catch (\Throwable) {}
        }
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
        try {
            (new Compra())->create($companyId, [
                'product_id' => $productId,
                'supplier_id' => $supplierId,
                'quantity' => $quantity,
                'purchase_price' => $purchasePrice,
                'sale_price' => $salePrice,
                'created_by' => $_SESSION['auth']['id'] ?? null,
            ]);
            Flash::add('success', 'Purchase registered and inventory updated.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/purchases');
    }
}
