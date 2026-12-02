<?php
$productos = [
    'Teclado',
    'Ratón',
    'Monitor',
    'Auriculares',
];

$carrito = [];
$error = '';
$productoSeleccionado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['carrito']) && is_string($_POST['carrito'])) {
        $carritoRecibido = json_decode($_POST['carrito'], true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($carritoRecibido)) {
            foreach ($carritoRecibido as $producto => $cantidad) {
                if (!is_string($producto) || !in_array($producto, $productos, true)) {
                    $error = 'El carrito contiene un producto no válido.';
                    break;
                }

                if (!is_int($cantidad) || $cantidad < 1) {
                    $error = 'El carrito contiene una cantidad no válida.';
                    break;
                }

                $carrito[$producto] = $cantidad;
            }
        } else {
            $error = 'No se pudo leer el contenido del carrito.';
        }
    } else {
        $error = 'No se recibió el contenido del carrito.';
    }

    $productoSeleccionado = isset($_POST['producto']) && is_string($_POST['producto'])
        ? $_POST['producto']
        : '';

    if ($error === '') {
        if (in_array($productoSeleccionado, $productos, true)) {
            $carrito[$productoSeleccionado] = isset($carrito[$productoSeleccionado])
                ? $carrito[$productoSeleccionado] + 1
                : 1;
        } else {
            $error = 'Selecciona un producto válido.';
        }
    }
}

$carritoJson = json_encode($carrito, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$carritoJsonSeguro = htmlspecialchars($carritoJson, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de la compra</title>
</head>

<body>
    <h1>Carrito de la compra</h1>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="producto">Producto:</label>
        <select id="producto" name="producto">
            <?php foreach ($productos as $producto): ?>
                <option value="<?= htmlspecialchars($producto, ENT_QUOTES, 'UTF-8') ?>" <?= $producto === $productoSeleccionado ? 'selected' : '' ?>>
                    <?= htmlspecialchars($producto, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="carrito" value="<?= $carritoJsonSeguro ?>">
        <button type="submit">Añadir</button>
    </form>

    <h2>Productos en el carrito</h2>
    <?php if ($carrito === []): ?>
        <p>El carrito está vacío.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($carrito as $producto => $cantidad): ?>
                <li><?= htmlspecialchars($producto, ENT_QUOTES, 'UTF-8') ?>: <?= $cantidad ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>

</html>