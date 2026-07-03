<?php
require 'auth.php';
require 'db.php';
requireLogin();

$user = currentUser();
$id = $_GET['id'] ?? 0;

try {
    // Validar propiedad del apunte de forma estricta
    $stmt = getDB()->prepare('SELECT * FROM apuntes WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $user['id']]);
    $apunte = $stmt->fetch();

    if (!$apunte) {
        die("Acceso denegado: Este apunte no te pertenece.");
    }
} catch (PDOException $e) {
    die("Error.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');

    if (!empty($titulo) && !empty($contenido)) {
        try {
            $update = getDB()->prepare('UPDATE apuntes SET titulo = ?, contenido = ? WHERE id = ? AND usuario_id = ?');
            $update->execute([$titulo, $contenido, $id, $user['id']]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Apunte</title>
    <style>
        body { font-family: sans-serif; background: #f8fafc; margin: 40px; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 4px; }
        textarea { height: 150px; }
        .btn { background: #d97706; color: white; padding: 10px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h3>✏️ Editar Apunte</h3>
        <form action="editar.php?id=<?= $id ?>" method="POST">
            <div class="group">
                <label>Título / Tema</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($apunte['titulo']) ?>" required>
            </div>
            <div class="group">
                <label>Anotaciones</label>
                <textarea name="contenido" required><?= htmlspecialchars($apunte['contenido']) ?></textarea>
            </div>
            <button type="submit" class="btn">Actualizar Cambios</button>
            <a href="index.php" style="margin-left: 15px; color: #64748b;">Volver</a>
        </form>
    </div>
</body>
</html>