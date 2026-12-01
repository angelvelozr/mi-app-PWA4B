<?php
// Taller semana 5 · Primer servidor funcional
// Ejecutar desde la carpeta del taller:  php -S localhost:8000 -t public

date_default_timezone_set('America/Guayaquil');      // XAMPP trae otra zona horaria por defecto

$metodo = $_SERVER['REQUEST_METHOD'];               // GET o POST
$ruta   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$hora   = date('H:i:s');

// Datos del formulario (solo llegan cuando se envía con POST)
$nombre  = trim($_POST['nombre'] ?? '');
$errores = [];

if ($metodo === 'POST' && $nombre === '') {
    $errores[] = 'Escribe tu nombre.';
}

$productos = ['Arroz 1 kg' => 1.25, 'Aceite 1 L' => 2.80, 'Azúcar 1 kg' => 1.10];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi primer servidor</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; max-width: 640px; margin: 40px auto; color: #1f2a44; }
        h1 { color: #00175a; }
        .caja { background: #eef4fb; padding: 14px 18px; border-radius: 8px; }
        .error { color: #c0392b; }
    </style>
</head>
<body>
    <h1>¡Hola desde el back-end!</h1>

    <div class="caja">
        <p>Método de la petición: <strong><?= $metodo ?></strong></p>
        <p>Ruta solicitada: <strong><?= htmlspecialchars($ruta) ?></strong></p>
        <p>Hora del servidor: <strong><?= $hora ?></strong></p>
    </div>

    <h2>Productos (desde un arreglo de PHP)</h2>
    <ul>
        <?php foreach ($productos as $producto => $precio): ?>
            <li><?= $producto ?>: $<?= number_format($precio, 2) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Saludo personalizado</h2>
    <?php foreach ($errores as $error): ?>
        <p class="error"><?= $error ?></p>
    <?php endforeach; ?>

    <?php if ($metodo === 'POST' && empty($errores)): ?>
        <p>¡Bienvenido, <strong><?= htmlspecialchars($nombre) ?></strong>!</p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="nombre" placeholder="Tu nombre">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
