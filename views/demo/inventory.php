<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. Mutations are disabled.</div>
<div class="card"><div class="card-header"><h3 class="card-title">Inventory movements</h3></div><div class="card-body table-responsive">
<table class="table table-striped js-export-table"><thead><tr><th>Product</th><th>Type</th><th>Quantity</th></tr></thead><tbody>
<?php foreach ($movements as $movement): ?><tr><td><?= e($movement['product_name']) ?></td><td><?= e($movement['movement_type']) ?></td><td><?= e($movement['quantity_delta']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
