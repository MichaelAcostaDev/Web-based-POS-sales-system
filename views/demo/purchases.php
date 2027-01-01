<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. Mutations are disabled.</div>
<div class="card"><div class="card-header"><h3 class="card-title">Purchases</h3></div><div class="card-body table-responsive">
<table class="table table-striped"><thead><tr><th>Document</th><th>Supplier</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php foreach ($purchases as $purchase): ?><tr><td><?= e($purchase['number']) ?></td><td><?= e($purchase['supplier']) ?></td><td>$<?= number_format($purchase['total'], 2) ?></td><td><span class="badge badge-success"><?= e($purchase['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
