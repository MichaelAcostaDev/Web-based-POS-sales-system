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
</body>
</html>
