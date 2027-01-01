<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. Purchase registration is disabled.</div>
<div class="card card-primary"><div class="card-header"><h3 class="card-title">Register purchase</h3></div><div class="card-body">
<form><fieldset disabled><div class="row">
<div class="col-md-3"><select class="form-control"><option>Product</option><?php foreach ($products as $product): ?><option><?= e($product['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><select class="form-control"><option>Supplier</option><?php foreach ($people as $person): ?><?php if ($person['kind'] === 'supplier'): ?><option><?= e($person['name']) ?></option><?php endif; ?><?php endforeach; ?></select></div>
<div class="col-md-2"><input class="form-control" type="number" placeholder="Quantity"></div><div class="col-md-2"><input class="form-control" type="number" placeholder="Purchase price"></div>
<div class="col-md-2"><button type="button" class="btn btn-primary btn-block">Register</button></div>
</div></fieldset></form></div></div>
<div class="card"><div class="card-header"><h3 class="card-title">Purchases</h3></div><div class="card-body table-responsive">
<table class="table table-bordered table-striped js-export-table"><thead><tr><th>Document</th><th>Supplier</th><th>Total</th><th>Status</th><th class="no-export">Actions</th></tr></thead><tbody>
<?php foreach ($purchases as $purchase): ?><tr><td><?= e($purchase['number']) ?></td><td><?= e($purchase['supplier']) ?></td><td>$<?= number_format($purchase['total'], 2) ?></td><td><span class="badge badge-success"><?= e($purchase['status']) ?></span></td><td class="no-export"><button class="btn btn-xs btn-info" disabled title="Read only"><i class="fas fa-eye"></i></button></td></tr><?php endforeach; ?>
</tbody></table></div></div>
