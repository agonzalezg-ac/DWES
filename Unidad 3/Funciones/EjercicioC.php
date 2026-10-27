<?php
// ===== RESTAURANTE "EL FUNCIONARIO" =====
// --- Cuenta con propina (por defecto, 10%) ---
$cuenta1 = 40;
$total1 = $cuenta1 + ($cuenta1 * 0.10);
echo "Mesa 1: " . $total1 . " €<br>";
$cuenta2 = 85;
$total2 = $cuenta2 + ($cuenta2 * 0.10);
echo "Mesa 2: " . $total2 . " €<br>";
$cuenta3 = 120;
$total3 = $cuenta3 + ($cuenta3 * 0.15);
echo "Mesa 3 (servicio especial): " . $total3 . " €<br>";
echo "<hr>";
// --- Menú del día (el postre por defecto es flan) ---
echo "Menú: sopa, pollo y flan<br>";
echo "Menú: ensalada, merluza y flan<br>";
echo "Menú: lentejas, ternera y helado<br>";
echo "<hr>";
// --- Ventas: mínimo y máximo de tres días ---
$lunes = 300;
$martes = 450;
$miercoles = 280;
$min1 = $lunes;
$max1 = $lunes;
if ($martes < $min1) {
    $min1 = $martes;
}
if ($miercoles < $min1) {
    $min1 = $miercoles;
}
if ($martes > $max1) {
    $max1 = $martes;
}
if ($miercoles > $max1) {
    $max1 = $miercoles;
}
echo "Semana 1 - Mínimo: " . $min1 . " - Máximo: " . $max1 . "<br>";
$jueves = 500;
$viernes = 320;
$sabado = 610;
$min2 = $jueves;
$max2 = $jueves;
if ($viernes < $min2) {
    $min2 = $viernes;
}
if ($sabado < $min2) {
    $min2 = $sabado;
}
if ($viernes > $max2) {
    $max2 = $viernes;
}
if ($sabado > $max2) {
    $max2 = $sabado;
}
echo "Semana 2 - Mínimo: " . $min2 . " - Máximo: " . $max2 . "<br>";
echo "<hr>";
// --- Mesas ocupadas ---
$mesas = 0;
$mesas = $mesas + 1;
$mesas = $mesas + 1;
$mesas = $mesas + 1;
echo "Mesas ocupadas: " . $mesas . "<br>";
echo "<hr>";
// --- Happy hour: descuento global en bebidas ---
$descuentoBebida = 0.20;
$bebida1 = 5 - (5 * $descuentoBebida);
echo "Cerveza: " . $bebida1 . " €<br>";
$bebida2 = 8 - (8 * $descuentoBebida);
echo "Vino: " . $bebida2 . " €<br>";
$descuentoBebida = 0.50; // última hora
$bebida3 = 5 - (5 * $descuentoBebida);
echo "Cerveza (última hora): " . $bebida3 . " €<br>";
?>