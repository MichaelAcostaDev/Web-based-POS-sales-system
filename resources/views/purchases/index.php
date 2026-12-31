<h1 class="h3 mb-3">Purchases</h1>
<form method="post" action="/purchases" class="card card-body mb-4">
    <?= \App\Support\Csrf::field() ?>
    <div class="row g-2">
        <div class="col-md-3">
            <select class="form-control" name="product_id" required>
                <option value="">Product</option>
                <?php foreach ($products as $product): ?><option value="<?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-control" name="supplier_id">
                <option value="">Supplier</option>
                <?php foreach ($suppliers as $supplier): ?><option value="<?= htmlspecialchars($supplier['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($supplier['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><input class="form-control" name="quantity" type="number" min="0.001" step="0.001" placeholder="Quantity" required></div>
        <div class="col-md-2"><input class="form-control" name="purchase_price" type="number" min="0" step="0.01" placeholder="Purchase price" required></div>
        <div class="col-md-2"><input class="form-control" name="sale_price" type="number" min="0" step="0.01" placeholder="Sale price" required></div>
        <div class="col-md-1"><button class="btn btn-primary w-100">Save</button></div>
    </div>
</form>
<table class="table table-striped"><thead><tr><th>Document</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach ($purchases as $purchase): ?><tr><td><?= htmlspecialchars(substr((string)$purchase['id'],0,8), ENT_QUOTES, 'UTF-8') ?></td><td>$<?= number_format((float)$purchase['total'],2) ?></td><td><?= htmlspecialchars($purchase['status'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$purchase['created_at'], ENT_QUOTES, 'UTF-8') ?></td></tr><?php endforeach; ?>
</tbody></table>
