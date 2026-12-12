<?php

require_once __DIR__ . '/saludo.php';

$saludo = obtenerSaludo();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica final DevOps</title>
</head>
<body>
    <h1><?= htmlspecialchars($saludo, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Aplicación PHP de la práctica final de DevOps.</p>
</body>
</html>
