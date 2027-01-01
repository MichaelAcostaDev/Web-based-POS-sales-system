<?php

namespace Controllers;

use App\Core\Database;
use App\Support\Flash;
use App\Support\Response;
use App\Support\View;
use Models\Producto;
use Models\SupabaseStorage;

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
            $imagePath = null;
            if (!empty($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = (string) $finfo->file($_FILES['image']['tmp_name']);
                $contents = (string) file_get_contents($_FILES['image']['tmp_name']);
                $extension = match ($mime) {
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    default => 'jpg',
                };
                $storagePath = 'companies/' . $companyId . '/products/' . bin2hex(random_bytes(16)) . '.' . $extension;
                (new SupabaseStorage())->upload($storagePath, $mime, $contents);
                $imagePath = $storagePath;
            }
            (new Producto())->create($companyId, [
                'category_id' => $categoryId,
                'name' => $name,
                'sku' => $sku,
                'purchase_price' => $purchasePrice,
                'sale_price' => $salePrice,
                'stock' => $stock,
                'image_path' => $imagePath,
            ]);
            Flash::add('success', 'Product created.');
        } catch (\Throwable $error) {
            Flash::add('danger', $error->getMessage());
        }
        Response::redirect('/products');
    }
}
