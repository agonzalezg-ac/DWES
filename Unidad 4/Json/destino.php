<?php
$pedido = null;

if (isset($_GET['pedido']) && is_string($_GET['pedido'])) {
    $pedido = json_decode($_GET['pedido'], true);
}

$pedidoValido = is_array($pedido)
    && array_key_exists('producto', $pedido)
    && array_key_exists('cantidad', $pedido)
    && is_scalar($pedido['producto'])
    && is_scalar($pedido['cantidad']);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Pedido recibido</title>
</head>

<body>
    <?php if ($pedidoValido): ?>
        <h1>Pedido recibido</h1>
        <p>Producto: <?= htmlspecialchars((string) $pedido['producto']) ?></p>
        <p>Cantidad: <?= htmlspecialchars((string) $pedido['cantidad']) ?></p>
        <?php if (isset($pedido['extras']) && is_array($pedido['extras'])): ?>
            <p>Extras: <?= htmlspecialchars(json_encode($pedido['extras'])) ?></p>
        <?php endif; ?>
    <?php else: ?>
        <p>Datos no válidos</p>
    <?php endif; ?>
</body>

</html>