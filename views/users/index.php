<div class="card">
    <div class="card-header"><h3 class="card-title">Users and roles</h3></div>
    <div class="card-body">
        <table class="table table-striped">
            <thead><tr><th>Auth user</th><th>Role</th><th>Created</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr><td><?= htmlspecialchars((string) $user['auth_user_id'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string) $user['role'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string) $user['created_at'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
