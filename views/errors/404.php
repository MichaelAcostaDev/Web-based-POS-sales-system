<?php $locale = \App\Support\Locale::current(); $spanish = $locale === 'es'; ?>
<!doctype html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - <?= $spanish ? 'Pagina no encontrada' : 'Page not found' ?></title>
    <link rel="stylesheet" href="/dist/css/adminlte.min.css">
</head>
<body class="hold-transition">
<main class="d-flex align-items-center justify-content-center" style="min-height:100vh">
    <section class="text-center">
        <h1 class="display-1 text-primary">404</h1>
        <h2><?= $spanish ? 'Pagina no encontrada' : 'Page not found' ?></h2>
        <p><?= $spanish ? 'La pagina que buscas no existe o fue movida.' : 'The page you are looking for does not exist or was moved.' ?></p>
        <a class="btn btn-primary" href="/"><?= $spanish ? 'Ir al inicio' : 'Go to home' ?></a>
        <a class="btn btn-outline-primary" href="/demo"><?= $spanish ? 'Abrir demostracion' : 'Open demo' ?></a>
    </section>
</main>
</body>
</html>
