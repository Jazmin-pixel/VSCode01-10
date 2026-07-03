<?php
require 'auth.php';
requireAdmin(); 
require 'db.php';


// Obtener el ID de la URL usando el operador de fusión nula
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = getDB()->prepare('DELETE FROM productos WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Error al eliminar el producto: " . $e->getMessage());
    }
}

// Redireccionar de vuelta al inventario principal
header('Location: index.php');
exit;