<?php
require 'db.php';

try { 
    $productos = getDB()->query('SELECT * FROM productos ORDER BY id DESC')->fetchAll();
} catch (PDOException $e) {
    die("Error al consultar datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario INDEL</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f8f9fa; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #0d1b2a; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn { padding: 8px 12px; text-decoration: none; color: white; border-radius: 4px; font-size: 14px; }
        .btn-nuevo { background-color: #2e7d32; display: inline-block; margin-bottom: 20px; }
        .btn-editar { background-color: #415a77; margin-right: 5px; }
        .btn-borrar { background-color: #da2c38; }
    </style>
</head>
<body>

    <h1>Inventario INDEL</h1>
    <a href="crear.php" class="btn btn-nuevo">+ Nuevo producto</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                    <td>$<?php echo number_format($p['precio'], 2); ?></td>
                    <td><?php echo $p['stock']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $p['id']; ?>" class="btn btn-editar">editar</a>
                        <a href="eliminar.php?id=<?php echo $p['id']; ?>" class="btn btn-borrar">borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>