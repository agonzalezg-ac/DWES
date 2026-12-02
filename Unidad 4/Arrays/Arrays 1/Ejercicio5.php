<?php
$productos = [
    "manzana" => 1.20,
    "pan" => 1.50,
    "leche" => 0.95,
    "arroz" => 2.10,
    "cafe" => 3.75
];

$buscar = "pan";

if (array_key_exists($buscar, $productos)) {
    echo "El precio de $buscar es " . $productos[$buscar] . " €<br>";
} else {
    echo "No tenemos $buscar<br>";
}

$precio = $productos[$buscar] ?? null;
if ($precio !== null) {
    echo "El precio de $buscar es " . $precio . " €";
} else {
    echo "No tenemos $buscar";
}

?>