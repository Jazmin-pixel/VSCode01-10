<?php
require 'auth.php';
require 'db.php';
requireLogin();

$user = currentUser();

try {
    // Filtro estricto por usuario_id para garantizar privacidad personal
    $stmt = getDB()->prepare('SELECT * FROM apuntes WHERE usuario_id = ? ORDER BY fecha_creacion DESC');
    $stmt->execute([$user['id']]);
    $misApuntes = $stmt->fetchAll();
} catch (PDOException $e) {
    $misApuntes = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Apuntes de Clase</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f8fafc; color: #1e293b; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 35px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 20px; }
        .btn-new { background: #2563eb; color: white; padding: 10px 15px; text-decoration: none; border-radius: 6px; font-weight: bold; }
        .btn-logout { background: #64748b; color: white; padding: 8px 12px; text-decoration: none; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; color: #475569; }
        .actions a { text-decoration: none; font-weight: bold; margin-right: 15px; }
        .edit { color: #d97706; }
        .delete { color: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2>📚 Libreta de Apuntes: <?= htmlspecialchars($user['nombre']) ?></h2>
            <small style="color: #64748b;">Espacio personal y privado de estudio</small>
        </div>
        <div>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>
    </div>

    <div style="margin-bottom: 25px; text-align: right;">
        <a href="crear.php" class="btn-new">➕ Redactar Nuevo Apunte</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Título del Tema</th>
                <th>Fecha de Registro</th>
                <th>Resumen de Contenido</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($misApuntes)): ?>
                <tr><td colspan="4" style="text-align: center; color: #64748b;">Aún no has guardado apuntes en tu libreta.</td></tr>
            <?php else: ?>
                <?php foreach ($misApuntes as $apunte): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($apunte['titulo']) ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($apunte['fecha_creacion'])) ?></td>
                        <td><?= htmlspecialchars(substr($apunte['contenido'], 0, 60)) ?>...</td>
                        <td class="actions">
                            <a href="editar.php?id=<?= $apunte['id'] ?>" class="edit">✏️ Editar</a>
                            <a href="eliminar.php?id=<?= $apunte['id'] ?>" class="delete" onclick="return confirm('¿Seguro que deseas eliminar este apunte?')">🗑️ Borrar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>