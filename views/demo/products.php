<div class="alert alert-info"><i class="fas fa-eye"></i> Fictional catalog. The product form is shown for parity but disabled in demo mode.</div>
<div class="row">
    <div class="col-lg-4">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Product details</h3></div>
            <div class="card-body">
                <form><fieldset disabled>
                    <div class="form-group"><label>Name</label><input class="form-control" placeholder="Product name"></div>
                    <div class="form-group"><label>SKU</label><input class="form-control" placeholder="SKU"></div>
                    <div class="form-group"><label>Category</label><select class="form-control"><option>Select category</option><?php foreach ($categories as $category): ?><option><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group"><label>Purchase price</label><input class="form-control" type="number" placeholder="0.00"></div>
                    <div class="form-group"><label>Sale price</label><input class="form-control" type="number" placeholder="0.00"></div>
                    <div class="form-group"><label>Stock</label><input class="form-control" type="number" placeholder="0"></div>
                    <div class="form-group"><label>Product image</label><input class="form-control-file" type="file"></div>
                    <button class="btn btn-primary btn-block" type="button">Create product</button>
                </fieldset></form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Products</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped js-export-table">
                    <thead><tr><th>Name</th><th>Category</th><th>SKU</th><th>Stock</th><th>Price</th><th class="no-export">Actions</th></tr></thead>
                    <tbody><?php foreach ($products as $product): ?>
                        <tr><td><?= e($product['name']) ?></td><td><?= e($product['category_name']) ?></td><td><?= e($product['sku']) ?></td><td><?= e($product['stock']) ?></td><td>$<?= number_format((float) $product['sale_price'], 2) ?></td><td class="no-export"><button class="btn btn-xs btn-info" disabled title="Read only"><i class="fas fa-eye"></i></button></td></tr>
                    <?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
