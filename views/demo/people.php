<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. Mutations are disabled.</div>
<div class="card"><div class="card-header"><h3 class="card-title">People</h3></div><div class="card-body table-responsive">
<table class="table table-striped"><thead><tr><th>Name</th><th>Type</th><th>Phone</th><th>Email</th></tr></thead><tbody>
<?php foreach ($people as $person): ?><tr><td><?= e($person['name']) ?></td><td><?= e($person['kind']) ?></td><td><?= e($person['phone']) ?></td><td><?= e($person['email']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
