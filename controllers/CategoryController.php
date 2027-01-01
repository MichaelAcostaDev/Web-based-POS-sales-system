<?php

namespace Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;
use Models\Categoria;

final class CategoryController
{
    public function index(): void
    {
        $categories = [];
        if (Database::isConfigured()) {
            try {
                $companyId = $_SESSION['current_company_id'] ?? null;
                if ($companyId) {
                    $categories = (new Categoria())->list($companyId);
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
            $companyId = $_SESSION['current_company_id'] ?? null;
            if (!$companyId) {
                throw new \RuntimeException('No active company');
            }
            (new Categoria())->create($companyId, $name, $description);
            Flash::add('success', 'Category created.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/categories');
    }

    public function delete(string $id): void
    {
        try {
            $companyId = $_SESSION['current_company_id'] ?? null;
            if (!$companyId) {
                throw new \RuntimeException('No active company');
            }
            (new Categoria())->delete($companyId, $id);
            Flash::add('success', 'Category deleted.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/categories');
    }
}
