<?php
require 'db.php';
session_start();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd   = $_POST['password'] ?? '';

    try {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($pwd, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre']  = $user['nombre'];
            header('Location: index.php');
            exit;
        } 
        else {
            $error = 'Credenciales incorrectas.';
        }
    } catch (PDOException $e) {
        $error = 'Error del sistema.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Libreta de Apuntes</title>
    <style>
        body { font-family: sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #334155; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 4px; }
        .btn { width: 100%; background: #0f172a; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .alert { background: #fef2f2; color: #b91c1c; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; border-left: 4px solid #b91c1c; }
        .success { background: #f0fdf4; color: #16a34a; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; border-left: 4px solid #16a34a; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Iniciar Sesión</h2>
        <?php if (isset($_GET['registrado'])): ?><div class="success">¡Registro exitoso! Inicia sesión.</div><?php endif; ?>
        <?php if ($error): ?><div class="alert"><?= $error ?></div><?php endif; ?>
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