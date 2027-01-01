<?php

namespace Controllers;

use App\Core\Database;
use App\Support\View;

final class InventoryController
{
    public function index(): void
    {
        $movements = [];
        $companyId = $_SESSION['current_company_id'] ?? null;
        if ($companyId && Database::isConfigured()) {
            try {
                $stmt = Database::connection()->prepare(
                    'SELECT im.*, p.name AS product_name FROM inventory_movements im JOIN products p ON p.id=im.product_id WHERE im.company_id=? ORDER BY im.created_at DESC LIMIT 100'
                );
                $stmt->execute([$companyId]);
                $movements = $stmt->fetchAll();
            } catch (\Throwable) {}
        }
        View::render('inventory/index', ['title' => 'Inventory movements', 'movements' => $movements]);
    }
}
