<?php
require 'auth.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - INDEL</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f8f9fa; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .role-badge { background: #0d1b2a; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; text-transform: uppercase; }
        .role-badge.admin { background: #da2c38; }
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 25px; }
        .card { background: #f1f5f9; padding: 20px; border-radius: 6px; text-decoration: none; color: inherit; border-left: 5px solid #415a77; transition: 0.2s; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .card.admin-only { border-left-color: #da2c38; }
        .btn-logout { background: #da2c38; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Hola, <?= htmlspecialchars($user['nombre']) ?> 
            <span class="role-badge <?= $user['rol'] ?>"><?= $user['rol'] ?></span>
        </h2>
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </div>

    <h3>Menú de Operaciones</h3>
    <div class="menu-grid">
        <a href="index.php" class="card">
            <h4>📦 Gestión de Productos (CRUD)</h4>
            <p>Visualiza, agrega o modifica existencias actuales en almacén.</p>
        </a>

        <?php if ($user['rol'] === 'admin'): ?>
            <a href="reportes.php" class="card admin-only">
                <h4>📊 Módulo de Reportería Avanzada</h4>
                <p>Accede a métricas de stock crítico, valor de inventario y descargas.</p>
            </a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>