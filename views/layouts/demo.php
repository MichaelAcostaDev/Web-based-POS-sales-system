<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Demo', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= asset('dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('plugins/fontawesome-free/css/all.min.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/demo">POS Demo</a>
        <div class="navbar-nav">
            <a class="nav-link" href="/demo/dashboard">Dashboard</a>
            <a class="nav-link" href="/demo/products">Products</a>
            <a class="nav-link" href="/demo/categories">Categories</a>
            <a class="nav-link" href="/login">Private login</a>
        </div>
    </div>
</nav>
<main class="container py-4"><?= $content ?></main>
</body>
</html>
