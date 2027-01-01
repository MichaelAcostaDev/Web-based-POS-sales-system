<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional categories. The form is shown for parity but disabled in demo mode.</div>
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Category details</h3></div>
            <div class="card-body"><form><fieldset disabled>
                <div class="form-group"><label>Name</label><input class="form-control" placeholder="Category name"></div>
                <div class="form-group"><label>Description</label><textarea class="form-control" placeholder="Description"></textarea></div>
                <button class="btn btn-primary btn-block" type="button">Create category</button>
            </fieldset></form></div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card"><div class="card-header"><h3 class="card-title">Categories</h3></div><div class="card-body table-responsive">
            <table class="table table-bordered table-striped js-export-table">
                <thead><tr><th>Name</th><th>Description</th><th>Status</th><th class="no-export">Actions</th></tr></thead>
                <tbody><?php foreach ($categories as $category): ?>
                    <tr><td><?= e($category['name']) ?></td><td><?= e($category['description']) ?></td><td><span class="badge badge-success">Active</span></td><td class="no-export"><button class="btn btn-xs btn-info" disabled title="Read only"><i class="fas fa-eye"></i></button></td></tr>
                <?php endforeach; ?></tbody>
            </table>
        </div></div>
    </div>
</div>
