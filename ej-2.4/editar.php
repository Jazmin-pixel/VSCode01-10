<?php
require 'auth.php';
requireAdmin(); 
require 'db.php';


$id = $_GET['id'] ?? null;
$error = '';
$producto = null;

if (!$id) {
    header('Location: index.php');
    exit;
}

// 1. Cargar los datos actuales del producto para rellenar el formulario
try {
    $stmt = getDB()->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
    
    if (!$producto) {
        die("El producto no existe.");
    }
} catch (PDOException $e) {
    die("Error al consultar datos: " . $e->getMessage());
}

// 2. Procesar la actualización cuando se envía el formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio      = trim($_POST['precio'] ?? '');
    $stock       = trim($_POST['stock'] ?? '');

    if (!empty($nombre) && $precio !== '' && $stock !== '') {
        try {
            // Sentencia preparada segura para el UPDATE
            $stmt = getDB()->prepare(
                'UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE id = ?'
            );
            $stmt->execute([$nombre, $descripcion, $precio, $stock, $id]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar el producto: ' . $e->getMessage();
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
    <title>Editar Producto</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f8f9fa; }
        .form-container { background: white; padding: 30px; max-width: 500px; margin: 0 auto; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], textarea, input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; }
        .btn-submit { background-color: #415a77; color: white; padding: 10px 15px; border: none; cursor: pointer; font-weight: bold; }
        .alert-error { background: #fdf2f2; color: #da2c38; padding: 10px; border-left: 4px solid #da2c38; margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Editar Producto #<?php echo htmlspecialchars($id); ?></h2>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="editar.php?id=<?php echo htmlspecialchars($id); ?>" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre del Producto *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="precio">Precio *</label>
                <input type="number" id="precio" name="precio" step="0.01" min="0" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
            </div>

            <div class="form-group">
                <label for="stock">Stock *</label>
                <input type="number" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($producto['stock']); ?>" required>
            </div>

            <button type="submit" class="btn-submit">Actualizar Producto</button>
            <a href="index.php" style="margin-left: 10px; color: #555;">Cancelar</a>
        </form>
    </div>

</body>
</html>