<?php
$precios = [12.5, 3, 45, 7.25, 19.99, 60];

$preciosConIva = array_map(function ($precio) {
    return round($precio * 1.21, 2);
}, $precios);

$preciosMayoresDe10 = array_filter($precios, function ($precio) {
    return $precio > 10;
});

$totalConReduce = array_reduce($precios, function ($total, $precio) {
    return $total + $precio;
}, 0);

$totalConArraySum = array_sum($precios);

$preciosFormatoEspañol = array_map(function ($precio) {
    return number_format($precio, 2, ',', '.') . ' €';
}, $precios);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Funciones de arrays</title>
</head>
<body>
    <h1>Funciones de arrays</h1>
    <pre><?php
    echo "Precios con IVA:\n";
    print_r($preciosConIva);
    echo "\nPrecios mayores de 10 €:\n";
    print_r($preciosMayoresDe10);
    echo "\nSuma con array_reduce: " . $totalConReduce . " €\n";
    echo "Suma con array_sum: " . $totalConArraySum . " €\n";
    echo "\nPrecios en formato español:\n";
    print_r($preciosFormatoEspañol);
    ?></pre>
</body>
</html>