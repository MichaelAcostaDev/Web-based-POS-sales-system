<h1 class="h3 mb-4">Fictional demo dashboard</h1>
<div class="row g-3">
    <div class="col-md-4"><div class="card p-3"><span class="text-muted">Sales</span><h2>$<?= number_format((float)$metrics['sales'], 2) ?></h2></div></div>
    <div class="col-md-4"><div class="card p-3"><span class="text-muted">Purchases</span><h2>$<?= number_format((float)$metrics['purchases'], 2) ?></h2></div></div>
    <div class="col-md-4"><div class="card p-3"><span class="text-muted">Stock units</span><h2><?= number_format((float)$metrics['stock']) ?></h2></div></div>
</div>
<h2 class="h5 mt-4">Recent sales</h2>
<table class="table">
    <thead><tr><th>Document</th><th>Customer</th><th>Total</th></tr></thead>
    <tbody>
    <?php foreach ($metrics['recent'] as $sale): ?>
        <tr><td><?= htmlspecialchars($sale['number'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($sale['customer'], ENT_QUOTES, 'UTF-8') ?></td><td>$<?= number_format((float)$sale['total'], 2) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
