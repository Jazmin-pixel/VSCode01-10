<?php
$errores = [];
$valores = ['nombre' => '', 'email' => '', 'asunto' => '', 'mensaje' => ''];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitizar entradas
    $valores['nombre']  = htmlspecialchars(trim($_POST['nombre']  ?? ''));
    $valores['email']   = htmlspecialchars(trim($_POST['email']   ?? ''));
    $valores['asunto']  = htmlspecialchars(trim($_POST['asunto']  ?? ''));
    $valores['mensaje'] = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

    // 2. Validar
    if (strlen($valores['nombre']) < 2) {
        $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    }
    if (!filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido.';
    }
    if (empty($valores['mensaje'])) {
        $errores[] = 'El mensaje no puede estar vacío.';
    }

    // 3. Si todo OK, guardar y limpiar
    if (empty($errores)) {
        $linea = date('Y-m-d H:i:s') . " | " . $valores['nombre']
                . " <" . $valores['email'] . "> | "
                . $valores['asunto'] . " | " . $valores['mensaje'] . "\n";

        file_put_contents('mensajes.txt', $linea, FILE_APPEND);

        $enviado = true;
        // Limpiar formulario restableciendo los valores por defecto
        $valores = ['nombre' => '', 'email' => '', 'asunto' => '', 'mensaje' => ''];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos</title>
    <style>
        /* Estilos base inspirados en la interfaz de la imagen */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f6;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background-color: #ffffff;
            width: 100%;
            max-width: 600px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-radius: 4px;
            box-sizing: border-box;
        }

        h2 {
            font-size: 32px;
            color: #0d1b2a; /* Azul Marino Muy Oscuro */
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 700;
        }

        /* Bloques de Alerta (Errores y Éxito) */
        .alert-error {
            background-color: #fdf2f2;
            border-left: 4px solid #da2c38; /* Rojo de error de la imagen */
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        
        .alert-error h4 {
            color: #da2c38;
            margin: 0 0 8px 0;
            font-size: 15px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 20px;
            color: #551a1a;
            font-size: 14px;
        }

        .alert-error li {
            margin-bottom: 5px;
        }

        .alert-success {
            background-color: #edf7ed;
            border-left: 4px solid #2e7d32;
            color: #1e4620;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* Campos del Formulario */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            color: #415a77; /* Azul Marino Grisáceo */
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cccccc;
            background-color: #ffffff;
            font-size: 15px;
            color: #1b263b;
            border-radius: 2px;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        /* Si hay errores, los campos vacíos o incorrectos se marcan en rojo suave */
        input:focus, textarea:focus {
            outline: none;
            border-color: #1b263b; /* Enfoque azul marino */
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Botón estilo bloque de la imagen adaptado a Azul Marino */
        .btn-submit {
            background-color: #0d1b2a; /* Azul Marino Intenso */
            color: #ffffff;
            border: none;
            padding: 12px 30px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 2px;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #1b263b; /* Azul un poco más claro al pasar el cursor */
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Contáctanos</h2>

        <?php if ($enviado): ?>
            <div class="alert-success">
                ¡El mensaje se ha enviado y registrado correctamente!
            </div>
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="alert-error">
                <h4>Errores en el formulario:</h4>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="contacto.php" method="POST">
            
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo $valores['nombre']; ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="<?php echo $valores['email']; ?>">
            </div>

            <div class="form-group">
                <label for="asunto">Asunto</label>
                <input type="text" id="asunto" name="asunto" value="<?php echo $valores['asunto']; ?>">
            </div>

            <div class="form-group">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje"><?php echo $valores['mensaje']; ?></textarea>
            </div>

            <button type="submit" class="btn-submit">Enviar</button>
            
        </form>
    </div>

</body>
</html>