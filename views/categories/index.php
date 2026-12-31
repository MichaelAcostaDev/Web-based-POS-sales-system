<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Categories</h1>
</div>
<div class="row">
    <div class="col-md-4">
        <form method="post" action="/categories" class="card card-body">
            <?= \App\Support\Csrf::field() ?>
            <input class="form-control mb-2" name="name" placeholder="Name" required>
            <textarea class="form-control mb-2" name="description" placeholder="Description"></textarea>
            <button class="btn btn-primary">Create category</button>
        </form>
    </div>
    <div class="col-md-8">
        <table class="table table-striped">
            <thead><tr><th>Name</th><th>Description</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= !empty($category['active']) ? 'Active' : 'Inactive' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
