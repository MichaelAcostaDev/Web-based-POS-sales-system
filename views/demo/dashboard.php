<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. This dashboard is read-only.</div>
<div class="row">
    <div class="col-lg-4 col-6"><div class="small-box bg-info"><div class="inner"><h3>$<?= number_format((float) $metrics['sales'], 2) ?></h3><p>Sales</p></div><div class="icon"><i class="fas fa-cash-register"></i></div></div></div>
    <div class="col-lg-4 col-6"><div class="small-box bg-success"><div class="inner"><h3>$<?= number_format((float) $metrics['purchases'], 2) ?></h3><p>Purchases</p></div><div class="icon"><i class="fas fa-cart-plus"></i></div></div></div>
    <div class="col-lg-4 col-6"><div class="small-box bg-warning"><div class="inner"><h3><?= number_format((float) $metrics['stock']) ?></h3><p>Stock units</p></div><div class="icon"><i class="fas fa-boxes"></i></div></div></div>
</div>
<div class="card"><div class="card-header"><h3 class="card-title">Recent sales</h3></div><div class="card-body table-responsive">
    <table class="table table-bordered table-striped js-export-table">
        <thead><tr><th>Document</th><th>Customer</th><th>Total</th><th class="no-export">Actions</th></tr></thead>
        <tbody><?php foreach ($metrics['recent'] as $sale): ?>
            <tr><td><?= e($sale['number']) ?></td><td><?= e($sale['customer']) ?></td><td>$<?= number_format((float) $sale['total'], 2) ?></td><td class="no-export"><button class="btn btn-xs btn-info" disabled title="Read only"><i class="fas fa-eye"></i></button></td></tr>
        <?php endforeach; ?></tbody>
    </table>
</div></div>
