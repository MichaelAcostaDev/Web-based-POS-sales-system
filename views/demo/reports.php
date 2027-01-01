<div class="row">
<div class="col-md-4"><div class="small-box bg-success"><div class="inner"><h3>$<?= number_format($reports['sales'], 2) ?></h3><p>Sales</p></div><div class="icon"><i class="fas fa-cash-register"></i></div></div></div>
<div class="col-md-4"><div class="small-box bg-info"><div class="inner"><h3>$<?= number_format($reports['purchases'], 2) ?></h3><p>Purchases</p></div><div class="icon"><i class="fas fa-cart-plus"></i></div></div></div>
<div class="col-md-4"><div class="small-box bg-warning"><div class="inner"><h3><?= (int) $reports['low_stock'] ?></h3><p>Low stock</p></div><div class="icon"><i class="fas fa-exclamation-triangle"></i></div></div></div>
</div>
<div class="card"><div class="card-header"><h3 class="card-title">Report summary</h3></div><div class="card-body table-responsive">
<table class="table table-bordered table-striped js-export-table"><thead><tr><th>Metric</th><th>Value</th></tr></thead><tbody>
<tr><td>Sales</td><td>$<?= number_format($reports['sales'], 2) ?></td></tr>
<tr><td>Purchases</td><td>$<?= number_format($reports['purchases'], 2) ?></td></tr>
<tr><td>Low stock products</td><td><?= (int) $reports['low_stock'] ?></td></tr>
</tbody></table></div></div>
