<div class="card">
    <div class="card-header"><h3 class="card-title">Inventory movements</h3></div>
    <div class="card-body">
        <table class="table table-striped">
            <thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($movements as $movement): ?>
                <tr><td><?= htmlspecialchars($movement['product_name'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars($movement['movement_type'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string) $movement['quantity_delta'], ENT_QUOTES, 'UTF-8') ?></td><td><?= htmlspecialchars((string) $movement['created_at'], ENT_QUOTES, 'UTF-8') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
