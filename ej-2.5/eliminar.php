<?php
require 'auth.php';
require 'db.php';
requireLogin();

$user = currentUser();
$id = $_GET['id'] ?? 0;

try {
    // Solo elimina si coincide el ID del apunte y el usuario dueño de la sesión
    $stmt = getDB()->prepare('DELETE FROM apuntes WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $user['id']]);
} catch (PDOException $e) {
    // Control de fallas
}

header('Location: index.php');
exit;