<?php

function refreshUserPermissions()
{
    global $conexion;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['idusuario'])) {
        return;
    }

    require_once __DIR__ . "/conexion.php";
    $idUsuario = (int) $_SESSION['idusuario'];
    $result = $conexion->query(
        "SELECT p.nombre
         FROM usuario_permiso up
         INNER JOIN permiso p ON p.idpermiso = up.idpermiso
         WHERE up.idusuario = '$idUsuario'"
    );

    if (!$result) {
        $_SESSION['permisos'] = [];
        return;
    }

    $permissions = [];
    while ($row = $result->fetch_assoc()) {
        $permissions[] = $row['nombre'];
    }
    $_SESSION['permisos'] = $permissions;
}

function normalizePermissionName($name)
{
    $name = strtolower(trim((string) $name));
    $name = str_replace([' ', '-', '_'], '', $name);
    return $name;
}

function userHasPermission($name)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $wanted = normalizePermissionName($name);
    foreach ($_SESSION['permisos'] ?? [] as $permission) {
        if (normalizePermissionName($permission) === $wanted) {
            return true;
        }
    }

    return false;
}

function requirePermission($name)
{
    if (!userHasPermission($name)) {
        http_response_code(404);
        header('Location: /views/404.php');
        exit;
    }
}
