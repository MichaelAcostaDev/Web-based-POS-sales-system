<h1 class="h3 mb-3">Demo categories</h1>
<div class="alert alert-info">Fictional categories. Mutations are disabled in demo mode.</div>
<table class="table table-striped">
    <thead><tr><th>Name</th><th>Description</th></tr></thead>
    <tbody>
    <?php foreach ($categories as $category): ?>
        <tr><td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
