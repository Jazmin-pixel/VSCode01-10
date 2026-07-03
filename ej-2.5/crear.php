<?php
require 'auth.php';
require 'db.php';
requireLogin();

$user = currentUser();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');

    if (!empty($titulo) && !empty($contenido)) {
        try {
            $stmt = getDB()->prepare('INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$user['id'], $titulo, $contenido]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al almacenar el apunte.';
        }
    } else {
        $error = 'Todos los campos son obligatorios.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Apunte</title>
    <style>
        body { font-family: sans-serif; background: #f8fafc; margin: 40px; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); max-width: 600px; margin: 0 auto; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 4px; }
        textarea { height: 150px; resize: vertical; }
        .btn { background: #2563eb; color: white; padding: 10px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h3>➕ Añadir Apunte a la Libreta</h3>
        <?php if ($error): ?><div style="color:red; margin-bottom:10px;"><?= $error ?></div><?php endif; ?>
        <form action="crear.php" method="POST">
            <div class="group">
                <label>Título de la Asignatura / Tema</label>
                <input type="text" name="titulo" required>
            </div>
            <div class="group">
                <label>Contenido / Anotaciones de la Clase</label>
                <textarea name="contenido" required></textarea>
            </div>
            <button type="submit" class="btn">Guardar Apunte</button>
            <a href="index.php" style="margin-left: 15px; color: #64748b;">Cancelar</a>
        </form>
    </div>
</body>
</html>