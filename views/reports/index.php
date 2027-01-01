<div class="row">
    <div class="col-md-4"><div class="card card-primary"><div class="card-header">Sales</div><div class="card-body"><h3><?= number_format((float) $reports['sales'], 2) ?></h3></div></div></div>
    <div class="col-md-4"><div class="card card-success"><div class="card-header">Purchases</div><div class="card-body"><h3><?= number_format((float) $reports['purchases'], 2) ?></h3></div></div></div>
    <div class="col-md-4"><div class="card card-warning"><div class="card-header">Low stock</div><div class="card-body"><h3><?= (int) $reports['low_stock'] ?></h3></div></div></div>
</div>
