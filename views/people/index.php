<div class="card">
    <div class="card-header"><h3 class="card-title">People</h3></div>
    <div class="card-body">
        <form method="post" action="/people" class="row g-2 mb-4">
            <?= \App\Support\Csrf::field() ?>
            <div class="col-md-2"><select name="kind" class="form-control"><option value="customer">Customer</option><option value="supplier">Supplier</option></select></div>
            <div class="col-md-3"><input name="name" class="form-control" placeholder="Name" required></div>
            <div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone"></div>
            <div class="col-md-3"><input name="email" class="form-control" type="email" placeholder="Email"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Create</button></div>
        </form>
        <h5>Customers</h5>
        <ul><?php foreach ($customers as $person): ?><li><?= htmlspecialchars($person['name'], ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
        <h5>Suppliers</h5>
        <ul><?php foreach ($suppliers as $person): ?><li><?= htmlspecialchars($person['name'], ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
    </div>
</div>
