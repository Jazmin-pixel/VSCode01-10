<?php
session_start();
require 'db.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd   = $_POST['password'] ?? '';

    try {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($pwd, $user['password_hash'])) {
            // Guardar datos en la sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre']  = $user['nombre'];

            // Adaptado para SQL Server: Cambiamos NOW() por GETDATE()
            $update = getDB()->prepare('UPDATE usuarios SET ultimo_login = GETDATE() WHERE id = ?');
            $update->execute([$user['id']]);

            header('Location: panel.php');
            exit;
        } else {
            $error = 'Email o contraseña incorrectos.';
        }
    } catch (PDOException $e) {
        $error = 'Error en el servidor: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - INDEL</title>
    <style>
        body { font-family: sans-serif; background: #f8f9fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn { width: 100%; background: #0d1b2a; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; }
        .alert-error { background: #fdf2f2; color: #da2c38; border-left: 4px solid #da2c38; }
        .alert-success { background: #f2fdf2; color: #2e7d32; border-left: 4px solid #2e7d32; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Iniciar Sesión</h2>
        
        <?php if (isset($_GET['registrado'])): ?>
            <div class="alert alert-success">¡Registro exitoso! Ya puedes iniciar sesión.</div>
        <?php endif; ?>
        
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" required>
            </div>
            <div class="group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Entrar</button>
        </form>
        <p style="text-align: center; font-size: 14px;">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
</body>
</html>