<?php $isDemo = $demoLayout ?? false; $locale = \App\Support\Locale::current(); ?>
<!doctype html>
<html lang="<?= htmlspecialchars($locale, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'POS', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= asset('plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('build/css/app.css') ?>">
    <?php if ($isDemo): ?>
    <link rel="stylesheet" href="<?= asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
    <?php endif; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
        <li class="nav-item d-none d-sm-inline-block"><span class="nav-link"><?= $isDemo ? 'Public Demo' : 'POS System' ?></span></li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <?php if (!$isDemo): ?>
        <li class="nav-item">
            <form method="post" action="/logout" class="d-inline">
                <?= \App\Support\Csrf::field() ?>
                <button class="btn btn-link nav-link">Logout</button>
            </form>
        </li>
        <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="/login">Private login</a></li>
        <?php endif; ?>
    </ul>
</nav>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= $isDemo ? '/demo' : '/dashboard' ?>" class="brand-link text-center"><span class="brand-text font-weight-light"><b>POS</b> Sales</span></a>
    <div class="sidebar">
        <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item"><a href="<?= $isDemo ? '/demo/dashboard' : '/dashboard' ?>" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a></li>
            <?php if (!$isDemo): ?>
            <li class="nav-item"><a href="/categories" class="nav-link"><i class="nav-icon fas fa-tags"></i><p>Categories</p></a></li>
            <li class="nav-item"><a href="/products" class="nav-link"><i class="nav-icon fas fa-box"></i><p>Products</p></a></li>
            <li class="nav-item"><a href="/people" class="nav-link"><i class="nav-icon fas fa-users"></i><p>People</p></a></li>
            <li class="nav-item"><a href="/purchases" class="nav-link"><i class="nav-icon fas fa-cart-plus"></i><p>Purchases</p></a></li>
            <li class="nav-item"><a href="/sales" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Sales</p></a></li>
            <li class="nav-item"><a href="/inventory" class="nav-link"><i class="nav-icon fas fa-warehouse"></i><p>Inventory</p></a></li>
            <li class="nav-item"><a href="/users" class="nav-link"><i class="nav-icon fas fa-user-shield"></i><p>Users</p></a></li>
            <li class="nav-item"><a href="/reports" class="nav-link"><i class="nav-icon fas fa-chart-bar"></i><p>Reports</p></a></li>
            <?php else: ?>
            <li class="nav-item"><a href="/demo/products" class="nav-link"><i class="nav-icon fas fa-box"></i><p>Products</p></a></li>
            <li class="nav-item"><a href="/demo/categories" class="nav-link"><i class="nav-icon fas fa-tags"></i><p>Categories</p></a></li>
            <li class="nav-item"><a href="/demo/people" class="nav-link"><i class="nav-icon fas fa-users"></i><p>People</p></a></li>
            <li class="nav-item"><a href="/demo/purchases" class="nav-link"><i class="nav-icon fas fa-cart-plus"></i><p>Purchases</p></a></li>
            <li class="nav-item"><a href="/demo/sales" class="nav-link"><i class="nav-icon fas fa-cash-register"></i><p>Sales</p></a></li>
            <li class="nav-item"><a href="/demo/inventory" class="nav-link"><i class="nav-icon fas fa-warehouse"></i><p>Inventory</p></a></li>
            <li class="nav-item"><a href="/demo/users" class="nav-link"><i class="nav-icon fas fa-user-shield"></i><p>Users</p></a></li>
            <li class="nav-item"><a href="/demo/reports" class="nav-link"><i class="nav-icon fas fa-chart-bar"></i><p>Reports</p></a></li>
            <?php endif; ?>
        </ul></nav>
    </div>
</aside>
<div class="content-wrapper">
<div class="content-header"><div class="container-fluid"><div class="row mb-2"><div class="col-sm-6"><h1 class="m-0"><?= htmlspecialchars($title ?? 'POS', ENT_QUOTES, 'UTF-8') ?></h1></div><div class="col-sm-6"><ol class="breadcrumb float-sm-right"><li class="breadcrumb-item"><a href="<?= $isDemo ? '/demo' : '/dashboard' ?>">Home</a></li><li class="breadcrumb-item active"><?= htmlspecialchars($title ?? 'POS', ENT_QUOTES, 'UTF-8') ?></li></ol></div></div></div></div>
<section class="content"><div class="container-fluid">
    <?php foreach (\App\Support\Flash::all() as $message): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
</div></section>
</div>
<footer class="main-footer"><strong>&copy; <?= date('Y') ?> Michael Acosta.</strong> <a href="https://github.com/MichaelAcostaDev"><i class="fab fa-github"></i> GitHub</a> <a class="float-right" href="https://www.linkedin.com/in/michael-acosta-dev/" target="_blank" rel="noopener"><i class="fab fa-linkedin"></i> LinkedIn</a></footer>
</div>
<script src="<?= asset('plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= asset('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (document.documentElement.lang !== 'es') return;
    const translations = {
        'Public Demo': 'Demostracion publica',
        'POS System': 'Sistema POS',
        'Logout': 'Cerrar sesion',
        'Private login': 'Inicio de sesion privado',
        'Dashboard': 'Panel',
        'Categories': 'Categorias',
        'Products': 'Productos',
        'People': 'Personas',
        'Purchases': 'Compras',
        'Sales': 'Ventas',
        'Inventory': 'Inventario',
        'Users': 'Usuarios',
        'Reports': 'Reportes',
        'Home': 'Inicio'
    };
    document.querySelectorAll('p, a, button, span').forEach(function (element) {
        const value = element.childNodes.length === 1 && element.firstChild.nodeType === Node.TEXT_NODE
            ? element.textContent.trim()
            : '';
        if (translations[value]) element.textContent = translations[value];
    });
});
</script>
<?php if ($isDemo): ?>
<script src="<?= asset('plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<script src="<?= asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') ?>"></script>
<script src="<?= asset('plugins/jszip/jszip.min.js') ?>"></script>
<script src="<?= asset('plugins/pdfmake/pdfmake.min.js') ?>"></script>
<script src="<?= asset('plugins/pdfmake/vfs_fonts.js') ?>"></script>
<script src="<?= asset('plugins/datatables-buttons/js/buttons.html5.min.js') ?>"></script>
<script src="<?= asset('plugins/datatables-buttons/js/buttons.print.min.js') ?>"></script>
<?php endif; ?>
<script src="<?= asset('dist/js/adminlte.min.js') ?>"></script>
<script src="<?= asset('build/js/app.js') ?>"></script>
</body>
</html>
