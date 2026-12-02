<?php
$pedido = [
    'producto' => 'Teclado',
    'cantidad' => 2,
    'extras' => ['color' => 'Negro', 'garantia' => '2 años'],
];

$pedidoJson = json_encode($pedido, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Enviar pedido</title>
</head>

<body>
    <h1>Pedido</h1>
    <a href="destino.php?pedido=<?= htmlspecialchars(urlencode($pedidoJson), ENT_QUOTES, 'UTF-8') ?>">
        Ver pedido
    </a>
</body>

</html>
