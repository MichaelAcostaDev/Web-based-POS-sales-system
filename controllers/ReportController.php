<?php

namespace Controllers;

use App\Core\Database;
use App\Support\View;

final class ReportController
{
    public function index(): void
    {
        $reports = ['sales' => 0, 'purchases' => 0, 'low_stock' => 0];
        $companyId = $_SESSION['current_company_id'] ?? null;
        if ($companyId && Database::isConfigured()) {
            try {
                $pdo = Database::connection();
                $queries = [
                    'sales' => 'SELECT COALESCE(SUM(total),0) FROM sales WHERE company_id=?',
                    'purchases' => 'SELECT COALESCE(SUM(total),0) FROM purchases WHERE company_id=?',
                    'low_stock' => 'SELECT COUNT(*) FROM products WHERE company_id=? AND stock<=minimum_stock',
                ];
                foreach ($queries as $key => $sql) {
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$companyId]);
                    $reports[$key] = (float) $stmt->fetchColumn();
                }
            } catch (\Throwable) {}
        }
        View::render('reports/index', ['title' => 'Reports', 'reports' => $reports]);
    }
}
