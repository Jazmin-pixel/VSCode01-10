<?php
require 'db.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $pwd    = $_POST['password'] ?? '';

    if (empty($nombre) || empty($email) || empty($pwd)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (strlen($pwd) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        try {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $stmt = getDB()->prepare('INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$nombre, $email, $hash]);

            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Este correo electrónico ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Estudiantes</title>
    <style>
        body { font-family: sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #334155; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 4px; }
        .btn { width: 100%; background: #2563eb; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .alert { background: #fef2f2; color: #b91c1c; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; border-left: 4px solid #b91c1c; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Crear Cuenta</h2>
        <?php if ($error): ?><div class="alert"><?= $error ?></div><?php endif; ?>
        <form action="registro.php" method="POST">
            <div class="group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="group">
                <label>Correo Institucional</label>
                <input type="email" name="email" required>
            </div>
            <div class="group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Registrarse</button>
        </form>
        <p style="text-align: center; font-size: 14px;">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>