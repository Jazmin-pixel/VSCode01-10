<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Nueva función para proteger pantallas exclusivas de Administradores
function requireAdmin(): void {
    requireLogin();
    if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] !== 'admin') {
        die("Acceso denegado: No tienes permisos de administrador para ver esta sección.");
    }
}

function currentUser(): ?array {
    return isset($_SESSION['user_id']) 
        ? ['id' => $_SESSION['user_id'], 'nombre' => $_SESSION['nombre'], 'rol' => $_SESSION['user_rol']]
        : null;
}