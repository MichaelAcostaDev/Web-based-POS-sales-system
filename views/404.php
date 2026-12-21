<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>404 - Pagina no encontrada</title>
  <link rel="stylesheet" href="/public/dist/css/adminlte.min.css">
</head>

<body class="hold-transition" style="background:#f4f6f9;">
  <div class="container text-center" style="padding-top:15vh;">
    <h1 class="display-1 text-danger">404</h1>
    <h2>Pagina no encontrada</h2>
    <p class="text-muted">No existe la vista solicitada o no tienes permiso para acceder.</p>
    <a href="/views/login.php" class="btn btn-primary mt-3">Iniciar sesion</a>
  </div>
</body>

</html>