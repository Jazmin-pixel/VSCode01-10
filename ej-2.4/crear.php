<?php
require 'auth.php';
requireAdmin(); 
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio      = trim($_POST['precio'] ?? '');
    $stock       = trim($_POST['stock'] ?? '');

    if (!empty($nombre) && $precio !== '' && $stock !== '') {
        try {
            // Sentencia preparada segura
            $stmt = getDB()->prepare(
                'INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)'
            );
            
            // Ejecución enviando las variables de forma segura
            $stmt->execute([
                $nombre,
                $descripcion,
                $precio,
                $stock
            ]);

            // Redirección al listado principal
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al insertar el producto: ' . $e->getMessage();
        }
    } else {
        $error = 'Por favor, rellene todos los campos obligatorios.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f8f9fa; }
        .form-container { background: white; padding: 30px; max-width: 500px; margin: 0 auto; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], textarea, input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; }
        .btn-submit { background-color: #0d1b2a; color: white; padding: 10px 15px; border: none; cursor: pointer; font-weight: bold; }
        .alert-error { background: #fdf2f2; color: #da2c38; padding: 10px; border-left: 4px solid #da2c38; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Agregar Nuevo Producto</h2>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="crear.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre del Producto *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"></textarea>
            </div>

            <div class="form-group">
                <label for="precio">Precio *</label>
                <input type="number" id="precio" name="precio" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" id="stock" name="stock" min="0" required>
            </div>

            <button type="submit" class="btn-submit">Guardar Producto</button>
            <a href="index.php" style="margin-left: 10px; color: #555;">Cancelar</a>
        </form>
    </div>

</body>
</html>