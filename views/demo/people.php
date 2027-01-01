<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. The create form is disabled.</div>
<div class="card card-primary"><div class="card-header"><h3 class="card-title">Customer or supplier</h3></div><div class="card-body">
<form><fieldset disabled><div class="row">
<div class="col-md-2"><select class="form-control"><option>Customer</option><option>Supplier</option></select></div>
<div class="col-md-3"><input class="form-control" placeholder="Name"></div><div class="col-md-2"><input class="form-control" placeholder="Phone"></div>
<div class="col-md-3"><input class="form-control" placeholder="Email"></div><div class="col-md-2"><button type="button" class="btn btn-primary btn-block">Create</button></div>
</div></fieldset></form></div></div>
<div class="card"><div class="card-header"><h3 class="card-title">People</h3></div><div class="card-body table-responsive">
<table class="table table-bordered table-striped js-export-table"><thead><tr><th>Name</th><th>Type</th><th>Phone</th><th>Email</th><th class="no-export">Actions</th></tr></thead><tbody>
<?php foreach ($people as $person): ?><tr><td><?= e($person['name']) ?></td><td><?= e($person['kind']) ?></td><td><?= e($person['phone']) ?></td><td><?= e($person['email']) ?></td><td class="no-export"><button class="btn btn-xs btn-info" disabled title="Read only"><i class="fas fa-eye"></i></button></td></tr><?php endforeach; ?>
</tbody></table></div></div>
