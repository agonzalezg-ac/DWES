<?php
$tienda = [
    "fruta" => [
        "Manzana" => ["precio" => 0.50, "stock" => 12],
        "Plátano" => ["precio" => 0.30, "stock" => 4],
        "Naranja" => ["precio" => 0.40, "stock" => 8],
    ],
    "bebida" => [
        "Agua" => ["precio" => 0.75, "stock" => 20],
        "Zumo" => ["precio" => 1.50, "stock" => 3],
        "Leche" => ["precio" => 1.10, "stock" => 10],
    ],
];

$valorAlmacen = 0;

foreach ($tienda as $productos) {
    foreach ($productos as $producto) {
        $valorAlmacen += $producto["precio"] * $producto["stock"];
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inventario de la tienda</title>
    <style>
        .stock-bajo {
            color: red;
        }
    </style>
</head>

<body>
    <h1>Inventario de la tienda</h1>

    <?php foreach ($tienda as $categoria => $productos): ?>
        <h2><?= htmlspecialchars(ucfirst($categoria)) ?></h2>
        <table border="1">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $nombre => $producto): ?>
                    <tr class="<?= $producto["stock"] < 5 ? "stock-bajo" : "" ?>">
                        <td><?= htmlspecialchars($nombre) ?></td>
                        <td><?= number_format($producto["precio"], 2, ",", ".") ?> €</td>
                        <td><?= $producto["stock"] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>

    <p>Valor total del almacén: <strong><?= number_format($valorAlmacen, 2, ",", ".") ?> €</strong></p>
</body>

</html>