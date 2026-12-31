<?php

namespace App\Controllers;

use App\Core\Database;
use App\Support\View;

final class DashboardController
{
    public function index(): void
    {
        $metrics = ['sales' => 0, 'purchases' => 0, 'stock' => 0, 'recent' => []];
        if (Database::isConfigured()) {
            try {
                $pdo = Database::connection();
                $companyId = $_SESSION['current_company_id'] ?? null;
                if ($companyId) {
                    $metrics['sales'] = (float) $pdo->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE company_id = " . $pdo->quote((string) $companyId))->fetchColumn();
                    $metrics['purchases'] = (float) $pdo->query("SELECT COALESCE(SUM(total),0) FROM purchases WHERE company_id = " . $pdo->quote((string) $companyId))->fetchColumn();
                    $metrics['stock'] = (float) $pdo->query("SELECT COALESCE(SUM(stock),0) FROM products WHERE company_id = " . $pdo->quote((string) $companyId))->fetchColumn();
                }
            } catch (\Throwable) {
                // The dashboard remains readable while database configuration is blocked.
            }
        }
        View::render('dashboard/index', ['title' => 'Dashboard', 'metrics' => $metrics, 'auth' => $_SESSION['auth']]);
    }
}
