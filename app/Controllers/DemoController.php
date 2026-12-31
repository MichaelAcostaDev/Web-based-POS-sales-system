<?php

namespace App\Controllers;

use App\Support\View;

final class DemoController
{
    public function index(): void
    {
        ResponseDemo::render('demo/index', 'Demo');
    }

    public function dashboard(): void
    {
        ResponseDemo::render('demo/dashboard', 'Demo Dashboard');
    }

    public function products(): void
    {
        ResponseDemo::render('demo/products', 'Demo Products');
    }

    public function categories(): void
    {
        ResponseDemo::render('demo/categories', 'Demo Categories');
    }
}

final class ResponseDemo
{
    public static function render(string $view, string $title): void
    {
        $metrics = [
            'sales' => 124850.50,
            'purchases' => 98240.00,
            'stock' => 384,
            'recent' => [
                ['number' => 'V-1048', 'customer' => 'Ana Torres', 'total' => 85.40],
                ['number' => 'V-1047', 'customer' => 'Carlos Rojas', 'total' => 42.75],
                ['number' => 'V-1046', 'customer' => 'María Pérez', 'total' => 118.20],
            ],
        ];
        $products = [
            ['name' => 'Café Premium 500g', 'category_name' => 'Bebidas', 'sku' => 'CAF-001', 'stock' => 48, 'sale_price' => 12.50],
            ['name' => 'Arroz 1kg', 'category_name' => 'Alimentos', 'sku' => 'ARR-001', 'stock' => 120, 'sale_price' => 3.25],
            ['name' => 'Chocolate con leche', 'category_name' => 'Snacks', 'sku' => 'CHO-001', 'stock' => 34, 'sale_price' => 2.40],
            ['name' => 'Agua mineral 1.5L', 'category_name' => 'Bebidas', 'sku' => 'AGU-001', 'stock' => 96, 'sale_price' => 1.80],
        ];
        $categories = [
            ['name' => 'Bebidas', 'description' => 'Cafés, aguas y refrescos'],
            ['name' => 'Alimentos', 'description' => 'Productos básicos'],
            ['name' => 'Snacks', 'description' => 'Bocadillos y dulces'],
        ];
        View::render($view, [
            'title' => $title,
            'metrics' => $metrics,
            'products' => $products,
            'categories' => $categories,
        ], 'demo');
    }
}
