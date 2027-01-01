<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'POS', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= asset('dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('plugins/fontawesome-free/css/all.min.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">POS System</a>
        <div class="navbar-nav">
            <a class="nav-link" href="/dashboard">Dashboard</a>
            <a class="nav-link" href="/categories">Categories</a>
            <a class="nav-link" href="/products">Products</a>
            <a class="nav-link" href="/purchases">Purchases</a>
            <a class="nav-link" href="/sales">Sales</a>
            <a class="nav-link" href="/people">People</a>
            <a class="nav-link" href="/inventory">Inventory</a>
            <a class="nav-link" href="/reports">Reports</a>
            <a class="nav-link" href="/users">Users</a>
            <a class="nav-link" href="/demo">Demo</a>
        </div>
        <form method="post" action="/logout" class="ms-auto">
            <?= \App\Support\Csrf::field() ?>
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>
<main class="container py-4">
    <?php foreach (\App\Support\Flash::all() as $message): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<footer class="border-top py-3 mt-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <small>
            &copy; <?= date('Y') ?> Michael Acosta.
            <a href="https://github.com/MichaelAcostaDev"><i class="fab fa-github"></i> GitHub</a>
        </small>
        <small>
            <a href="https://www.linkedin.com/in/michael-acosta-dev/" target="_blank" rel="noopener">
                <i class="fab fa-linkedin"></i> LinkedIn
            </a>
        </small>
    </div>
</footer>
<script src="<?= asset('plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= asset('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('dist/js/adminlte.min.js') ?>"></script>
</body>
</html>
