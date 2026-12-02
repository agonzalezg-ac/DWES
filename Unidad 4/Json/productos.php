<?php
$productos = [
    'Teclado' => 29.99,
    'Ratón' => 14.50,
    'Monitor' => 179.99,
    'Auriculares' => 39.95,
];

$productosRecibidos = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jsonRecibido = isset($_POST['productos']) && is_string($_POST['productos'])
        ? $_POST['productos']
        : '';
    $productosRecibidos = json_decode($jsonRecibido, true);
}

$productosJson = htmlspecialchars(json_encode($productos), );
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos y precios</title>
</head>

<body>
    <form method="post">
        <input type="hidden" name="productos" value="<?= $productosJson ?>">
        <button type="submit">Enviar</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productosRecibidos as $producto => $precio): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $producto) ?></td>
                    <td><?= htmlspecialchars((string) $precio) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>