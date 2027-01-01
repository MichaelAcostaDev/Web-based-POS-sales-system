<?php

namespace Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;
use Models\Venta;

final class SaleController
{
    public function index(): void
    {
        $data = ['products' => [], 'customers' => [], 'sales' => []];
        $companyId = $_SESSION['current_company_id'] ?? null;
        if ($companyId && Database::isConfigured()) {
            try {
                $data = (new Venta())->options($companyId);
            } catch (\Throwable) {}
        }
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
        try {
            (new Venta())->create($companyId, [
                'product_id' => $productId,
                'customer_id' => $customerId,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'payment_method' => $paymentMethod,
                'created_by' => $_SESSION['auth']['id'] ?? null,
            ]);
            Flash::add('success', 'Sale registered and inventory updated.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/sales');
    }
}
