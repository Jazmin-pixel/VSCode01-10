<?php
require 'auth.php';
require 'db.php';

// Proteger la zona mediante el helper
requireLogin();

$user = currentUser();
$fecha_ultimo_login = "Primer inicio de sesión";

try {
    // Consultar el registro para extraer la fecha actualizada por SQL Server
    $stmt = getDB()->prepare('SELECT ultimo_login FROM usuarios WHERE id = ?');
    $stmt->execute([$user['id']]);
    $datos = $stmt->fetch();
    
    if ($datos && $datos['ultimo_login']) {
        // Formatear la fecha para que se vea elegante en pantalla
        $fecha_ultimo_login = date('d/m/Y H:i:s', strtotime($datos['ultimo_login']));
    }
} catch (PDOException $e) {
    // Si hay falla silenciosa, mantiene el texto por defecto
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Privado - INDEL</title>
    <style>
         body { font-family: sans-serif; margin: 40px; background: #f8f9fa; }
        .panel { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .btn-logout { background: #da2c38; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .info-card { background: #f1f5f9; padding: 20px; border-radius: 6px; margin-top: 20px; border-left: 4px solid #0d1b2a; }
    </style>
</head>
<body>

    <div class="panel">
        <div class="header">
            <h2>Bienvenido, <?= htmlspecialchars($user['nombre']) ?> 👋</h2>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>
        
        <p>Has ingresado exitosamente a la zona protegida del sistema.</p>
        
        <div class="info-card">
            <strong>Último acceso registrado:</strong> 
            <span><?= $fecha_ultimo_login ?></span>
        </div>
        
        <p style="margin-top: 30px;">
            <a href="index.php" style="color: #0d1b2a; font-weight: bold;">➡️ Ir al Gestor de Productos CRUD</a>
        </p>
    </div>

</body>
</html>