<?php

namespace Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;
use Models\Persona;

final class PeopleController
{
    public function index(): void
    {
        $customers = $suppliers = [];
        $companyId = $_SESSION['current_company_id'] ?? null;
        if ($companyId && Database::isConfigured()) {
            try {
                $model = new Persona();
                $customers = $model->list($companyId, 'customer');
                $suppliers = $model->list($companyId, 'supplier');
            } catch (\Throwable) {}
        }
        View::render('people/index', ['title' => 'Customers and suppliers', 'customers' => $customers, 'suppliers' => $suppliers]);
    }

    public function store(): void
    {
        $companyId = $_SESSION['current_company_id'] ?? null;
        $kind = (string) ($_POST['kind'] ?? '');
        $name = trim((string) ($_POST['name'] ?? ''));
        if (!$companyId || !in_array($kind, ['customer', 'supplier'], true) || $name === '') {
            Flash::add('danger', 'Valid person data is required.');
            Response::redirect('/people');
        }
        try {
            (new Persona())->create($companyId, $kind, [
                'name' => $name,
                'document_type' => trim((string) ($_POST['document_type'] ?? '')),
                'document_number' => trim((string) ($_POST['document_number'] ?? '')),
                'address' => trim((string) ($_POST['address'] ?? '')),
                'phone' => trim((string) ($_POST['phone'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
            ]);
            Flash::add('success', 'Person created.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/people');
    }
}
