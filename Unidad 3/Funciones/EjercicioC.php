<?php
// ===== RESTAURANTE "EL FUNCIONARIO" =====
// --- Cuenta con propina (por defecto, 10%) ---
function conPropina($cuenta, $propina = 0.10)
{
    $total = $cuenta + ($cuenta * $propina);
    return $total;
}
$cuenta1 = 40;
echo "Mesa 1: " . conPropina($cuenta1) . " €<br>";
$cuenta2 = 85;
echo "Mesa 2: " . conPropina($cuenta2) . " €<br>";
$cuenta3 = 120;
echo "Mesa 3 (servicio especial): " . conPropina($cuenta3, 0.15) . " €<br>";
echo "<hr>";
// --- Menú del día (el postre por defecto es flan) ---
function menu($primero, $segundo, $postre = "flan")
{
    return "Menú: " . $primero . ", " . $segundo . " y " . $postre . "<br>";
}
echo menu("sopa", "pollo");
echo menu("ensalada", "merluza");
echo menu("lentejas", "ternero", "helado");
echo "<hr>";
// --- Ventas: mínimo y máximo de tres días ---
function minMax($a, $b, $c)
{
    $min = $a;
    $max = $a;
    if ($b < $min) {
        $min = $b;
    }
    if ($c < $min) {
        $min = $c;
    }
    if ($b > $max) {
        $max = $b;
    }
    if ($c > $max) {
        $max = $c;
    }
    return [$min, $max];
}
$lunes = 300;
$martes = 450;
$miercoles = 280;
$array1 = minMax($lunes, $martes, $miercoles);
echo "Semana 1 - Mínimo: " . $array1[0] . " - Máximo: " . $array1[1] . "<br>";
$jueves = 500;
$viernes = 320;
$sabado = 610;
$array2 = minMax($jueves, $viernes, $sabado);
echo "Semana 2 - Mínimo: " . $array2[0] . " - Máximo: " . $array2[1] . "<br>";
echo "<hr>";
// --- Mesas ocupadas ---
function ocuparMesa(&$mesas)
{
    $mesas++;
}
$mesas = 0;
ocuparMesa($mesas);
ocuparMesa($mesas);
ocuparMesa($mesas);
echo "Mesas ocupadas: " . $mesas . "<br>";
echo "<hr>";
// --- Happy hour: descuento global en bebidas ---
function precioBebida($precio)
{
    global $descuentoBebida;
    return $precio - ($precio * $descuentoBebida);
}
$descuentoBebida = 0.20;
echo "Cerveza: " . precioBebida(5) . " €<br>";
echo "Vino: " . precioBebida(8) . " €<br>";
$descuentoBebida = 0.50; // última hora
echo "Cerveza (última hora): " . precioBebida(5) . " €<br>";
?>