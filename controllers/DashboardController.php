<?php

namespace Controllers;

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
                    $queries = [
                        'sales' => 'SELECT COALESCE(SUM(total),0) FROM sales WHERE company_id=?',
                        'purchases' => 'SELECT COALESCE(SUM(total),0) FROM purchases WHERE company_id=?',
                        'stock' => 'SELECT COALESCE(SUM(stock),0) FROM products WHERE company_id=?',
                    ];
                    foreach ($queries as $metric => $sql) {
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([$companyId]);
                        $metrics[$metric] = (float) $stmt->fetchColumn();
                    }
                }
            } catch (\Throwable) {
                // The dashboard remains readable while database configuration is blocked.
            }
        }
        View::render('dashboard/index', ['title' => 'Dashboard', 'metrics' => $metrics, 'auth' => $_SESSION['auth']]);
    }
}
