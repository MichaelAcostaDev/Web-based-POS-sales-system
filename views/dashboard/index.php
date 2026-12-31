<h1 class="h3 mb-4">Dashboard</h1>
<div class="row g-3">
    <div class="col-md-4"><div class="card p-3"><span class="text-muted">Sales</span><h2>$<?= number_format((float)$metrics['sales'], 2) ?></h2></div></div>
    <div class="col-md-4"><div class="card p-3"><span class="text-muted">Purchases</span><h2>$<?= number_format((float)$metrics['purchases'], 2) ?></h2></div></div>
    <div class="col-md-4"><div class="card p-3"><span class="text-muted">Stock units</span><h2><?= number_format((float)$metrics['stock'], 2) ?></h2></div></div>
</div>
