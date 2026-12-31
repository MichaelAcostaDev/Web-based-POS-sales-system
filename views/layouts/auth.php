<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'POS', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= asset('dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('plugins/fontawesome-free/css/all.min.css') ?>">
</head>
<body class="bg-light">
<main class="container py-5">
    <?php foreach ($messages ?? [] as $message): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
</body>
</html>
