<?php
require 'db.php';
$error = null;
$exito = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $pwd    = $_POST['password'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');

    if (strlen($pwd) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif (empty($email) || empty($nombre)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        try {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            
            $stmt = getDB()->prepare('INSERT INTO usuarios (email, password_hash, nombre) VALUES (?, ?, ?)');
            $stmt->execute([$email, $hash, $nombre]);

            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $e) {
            // Captura si el correo ya existe (violación de restricción UNIQUE)
            $error = 'Ese email ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - INDEL</title>
    <style>
        body { font-family: sans-serif; background: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; background: #2e7d32; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; }
        .alert-error { background: #fdf2f2; color: #da2c38; border-left: 4px solid #da2c38; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Crear Cuenta</h2>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        
        <form action="registro.php" method="POST">
            <div class="group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" required>
            </div>
            <div class="group">
                <label>Contraseña (Mínimo 8 caracteres)</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Registrarse</button>
        </form>
        <p style="text-align: center; font-size: 14px;">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>