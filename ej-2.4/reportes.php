<?php
// ej-2.4/reportes.php
require 'auth.php';
require 'db.php';

// Seguridad: Si no es admin, el helper detiene la ejecución inmediatamente
requireAdmin();

try {
    $db = getDB();

    // Reporte 1: Valor total del inventario (SUM de precio * cantidad)
    $resValor = $db->query("SELECT SUM(precio * stock) AS valor_total FROM productos")->fetch();
    $valorTotal = $resValor['valor_total'] ?? 0;

    // Reporte 2: Cantidad total de artículos físicos en bodega
    $resItems = $db->query("SELECT SUM(stock) AS total_items FROM productos")->fetch();
    $totalItems = $resItems['total_items'] ?? 0;

    // Reporte 3: Alerta de Stock Crítico (Productos con menos de 10 unidades)
    $stockCritico = $db->query("SELECT * FROM productos WHERE stock < 10 ORDER BY stock ASC")->fetchAll();

    // Reporte 4: TOP 5 productos más caros (Usando TOP en lugar de LIMIT de MySQL)
    $topCaros = $db->query("SELECT TOP 5 nombre, precio, stock FROM productos ORDER BY precio DESC")->fetchAll();

} catch (PDOException $e) {
    die("Error al generar reportes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportería Avanzada - INDEL</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f8f9fa; }
        .wrapper { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .kpi-container { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .kpi { background: #0d1b2a; color: white; padding: 20px; border-radius: 6px; text-align: center; }
        .kpi h3 { margin: 0; font-size: 14px; text-transform: uppercase; opacity: 0.8; }
        .kpi p { margin: 10px 0 0 0; font-size: 32px; font-weight: bold; }
        .kpi.secundario { background: #415a77; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #f1f5f9; color: #333; }
        .alert-row { background: #fdf2f2; color: #da2c38; font-weight: bold; }
        .btn-volver { display: inline-block; background: #333; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="wrapper">
    <h2>📊 Panel de Reportería Gerencial</h2>
    <p>Acceso exclusivo de administración.</p>

    <div class="kpi-container">
        <div class="kpi">
            <h3>Valor Financiero del Inventario</h3>
            <p>$<?= number_format($valorTotal, 2) ?></p>
        </div>
        <div class="kpi secundario">
            <h3>Volumen Total de Unidades</h3>
            <p><?= number_format($totalItems) ?> uds.</p>
        </div>
    </div>

    <h3>⚠️ Alerta de Stock Crítico (Menos de 10 unidades)</h3>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Existencias Actuales</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($stockCritico)): ?>
                <tr><td colspan="3">No hay productos en riesgo de desabastecimiento.</td></tr>
            <?php else: ?>
                <?php foreach ($stockCritico as $p): ?>
                    <tr class="alert-row">
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= $p['stock'] ?> unidades</td>
                        <td>RECOMPRAR YA</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?> </tbody>
    </table>

    <h3>💎 Top 5 Productos de Mayor Valor</h3>
    <table>
        <thead>
            <tr>
                <th>Nombre del Producto</th>
                <th>Precio Unitario</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topCaros as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td>$<?= number_format($p['precio'], 2) ?></td>
                    <td><?= $p['stock'] ?> disponibles</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="panel.php" class="btn-volver">⬅️ Volver al Panel</a>
</div>

</body>
</html>