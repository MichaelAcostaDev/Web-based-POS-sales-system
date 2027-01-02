<?php $locale = \App\Support\Locale::current(); ?>
<!doctype html>
<html lang="<?= htmlspecialchars($locale, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'POS', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= asset('plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('dist/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('build/css/app.css') ?>">
</head>
<body class="hold-transition <?= htmlspecialchars($authPageClass ?? 'login-page', ENT_QUOTES, 'UTF-8') ?>">
<div class="<?= htmlspecialchars($authBoxClass ?? 'login-box', ENT_QUOTES, 'UTF-8') ?>">
    <div class="card card-outline card-primary">
        <div class="card-header text-center"><a href="/" class="h1"><b>POS</b></a></div>
        <div class="card-body login-card-body">
    <?php foreach ($messages ?? [] as $message): ?>
        <div class="alert alert-<?= htmlspecialchars($message['type'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
        </div>
    </div>
</div>
<script src="<?= asset('plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= asset('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('dist/js/adminlte.min.js') ?>"></script>
<script src="<?= asset('build/js/app.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (document.documentElement.lang !== 'es') return;
    const translations = {
        'Sign in to start your session': 'Inicia sesion para comenzar',
        'Email': 'Correo electronico',
        'Password': 'Contrasena',
        'Sign in': 'Iniciar sesion',
        'Open public demo': 'Abrir demostracion publica',
        'I forgot my password': 'Olvide mi contrasena',
        'Create an account': 'Crear una cuenta',
        'Confirming your email...': 'Confirmando tu correo...',
        'Email confirmed. You can now sign in.': 'Correo confirmado. Ya puedes iniciar sesion.'
    };
    document.querySelectorAll('p, a, button, label').forEach(function (element) {
        const value = element.childNodes.length === 1 && element.firstChild.nodeType === Node.TEXT_NODE
            ? element.textContent.trim()
            : '';
        if (translations[value]) element.textContent = translations[value];
    });
});
</script>
</body>
</html>
