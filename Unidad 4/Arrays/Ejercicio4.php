<?php
$productos = [
    "Manzana" => 1.20,
    "Pan" => 1.50,
    "Leche" => 0.95,
    "Arroz" => 2.10,
    "Cafe" => 3.75
];

echo "<pre>Array inicial:\n";
print_r($productos);
echo "</pre>";

$productos["Queso"] = 4.20;
echo "<pre>Después de añadir Queso:\n";
print_r($productos);
echo "</pre>";

$productos["Pan"] = 1.80;
echo "<pre>Después de cambiar el precio del Pan:\n";
print_r($productos);
echo "</pre>";

unset($productos["Leche"]);
echo "<pre>Después de borrar Leche:\n";
print_r($productos);
echo "</pre>";
?>