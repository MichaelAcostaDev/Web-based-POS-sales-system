<h1 class="h3 mb-3">Demo products</h1>
<div class="alert alert-info">Fictional catalog. Mutations are disabled in demo mode.</div>
<table class="table table-striped">
    <thead><tr><th>Name</th><th>Category</th><th>SKU</th><th>Stock</th><th>Price</th></tr></thead>
    <tbody>
    <?php foreach ($products as $product): ?>
        <tr><td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($product['sku'], ENT_QUOTES, 'UTF-8') ?></td><td><?= $product['stock'] ?></td><td>$<?= number_format((float)$product['sale_price'], 2) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
