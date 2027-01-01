<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Products</h1>
</div>
<div class="row">
    <div class="col-md-4">
        <form method="post" action="/products" enctype="multipart/form-data" class="card card-body">
            <?= \App\Support\Csrf::field() ?>
            <input class="form-control mb-2" name="name" placeholder="Name" required>
            <input class="form-control mb-2" name="sku" placeholder="SKU">
            <select class="form-control mb-2" name="category_id">
                <option value="">No category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
            <input class="form-control mb-2" name="purchase_price" type="number" min="0" step="0.01" value="0" placeholder="Purchase price">
            <input class="form-control mb-2" name="sale_price" type="number" min="0" step="0.01" value="0" placeholder="Sale price">
            <input class="form-control mb-3" name="stock" type="number" min="0" step="0.001" value="0" placeholder="Stock">
            <input class="form-control mb-3" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <button class="btn btn-primary">Create product</button>
        </form>
    </div>
    <div class="col-md-8 table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Name</th><th>Category</th><th>SKU</th><th>Stock</th><th>Price</th></tr></thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($product['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($product['sku'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>$<?= number_format((float)$product['sale_price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
