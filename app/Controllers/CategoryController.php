<?php

namespace App\Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;

final class CategoryController
{
    public function index(): void
    {
        $categories = [];
        if (Database::isConfigured()) {
            try {
                $pdo = Database::connection();
                $companyId = $_SESSION['current_company_id'] ?? null;
                if ($companyId) {
                    $stmt = $pdo->prepare('SELECT id, name, description, active FROM categories WHERE company_id = ? ORDER BY name');
                    $stmt->execute([$companyId]);
                    $categories = $stmt->fetchAll();
                }
            } catch (\Throwable) {}
        }
        View::render('categories/index', ['title' => 'Categories', 'categories' => $categories]);
    }

    public function store(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '') {
            Flash::add('danger', 'Category name is required.');
            Response::redirect('/categories');
        }
        try {
            $pdo = Database::connection();
            $companyId = $_SESSION['current_company_id'] ?? null;
            if (!$companyId) {
                throw new \RuntimeException('No active company');
            }
            $stmt = $pdo->prepare('INSERT INTO categories(company_id,name,description) VALUES(?,?,?)');
            $stmt->execute([$companyId, $name, $description]);
            Flash::add('success', 'Category created.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/categories');
    }

    public function delete(string $id): void
    {
        try {
            $pdo = Database::connection();
            $companyId = $_SESSION['current_company_id'] ?? null;
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ? AND company_id = ?');
            $stmt->execute([$id, $companyId]);
            Flash::add('success', 'Category deleted.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/categories');
    }
}
