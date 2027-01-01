<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional demo data. Mutations are disabled.</div>
<div class="card"><div class="card-header"><h3 class="card-title">Users and roles</h3></div><div class="card-body table-responsive">
<table class="table table-striped js-export-table"><thead><tr><th>User</th><th>Role</th></tr></thead><tbody>
<?php foreach ($users as $user): ?><tr><td><?= e($user['auth_user_id']) ?></td><td><span class="badge badge-primary"><?= e($user['role']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
