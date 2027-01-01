<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. Mutations are disabled.</div>
<div class="card"><div class="card-header"><h3 class="card-title">Sales</h3></div><div class="card-body table-responsive">
<table class="table table-striped"><thead><tr><th>Document</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php foreach ($sales as $sale): ?><tr><td><?= e($sale['number']) ?></td><td><?= e($sale['customer']) ?></td><td>$<?= number_format($sale['total'], 2) ?></td><td><span class="badge badge-success"><?= e($sale['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
