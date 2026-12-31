<h1 class="h3 mb-3">Sales / POS</h1>
<form method="post" action="/sales" class="card card-body mb-4">
    <?= \App\Support\Csrf::field() ?>
    <div class="row g-2">
        <div class="col-md-3">
            <select class="form-control" name="product_id" required>
                <option value="">Product</option>
                <?php foreach ($products as $product): ?><option value="<?= htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> (stock <?= htmlspecialchars((string)$product['stock'], ENT_QUOTES, 'UTF-8') ?>)</option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-control" name="customer_id">
                <option value="">Customer</option>
                <?php foreach ($customers as $customer): ?><option value="<?= htmlspecialchars($customer['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($customer['name'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><input class="form-control" name="quantity" type="number" min="0.001" step="0.001" placeholder="Quantity" required></div>
        <div class="col-md-2"><input class="form-control" name="unit_price" type="number" min="0" step="0.01" placeholder="Unit price" required></div>
        <div class="col-md-2"><select class="form-control" name="payment_method"><option value="cash">Cash</option><option value="card">Card</option><option value="transfer">Transfer</option></select></div>
        <div class="col-md-1"><button class="btn btn-primary w-100">Sale</button></div>
    </div>
</form>
<table class="table table-striped"><thead><tr><th>Document</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach ($sales as $sale): ?><tr><td><?= htmlspecialchars(substr((string)$sale['id'],0,8), ENT_QUOTES, 'UTF-8') ?></td><td>$<?= number_format((float)$sale['total'],2) ?></td><td><?= htmlspecialchars($sale['payment_method'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($sale['status'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string)$sale['created_at'], ENT_QUOTES, 'UTF-8') ?></td></tr><?php endforeach; ?>
</tbody></table>
