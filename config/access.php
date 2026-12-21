<?php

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
        header('Location: 404.php');
        exit;
    }
}
