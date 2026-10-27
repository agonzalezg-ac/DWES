<?php
// ===== CUENTA BANCARIA =====
function formatear($cantidad, $moneda = "€")
{
    return number_format($cantidad, 2) . " " . $moneda . "<br>";
}
$saldo = 1000;
echo "Saldo inicial: " . formatear($saldo);
// --- Ingresos ---
function ingresar(&$saldo, $cantidad)
{
    $saldo += $cantidad;
}
ingresar($saldo, 250);
echo "Ingreso de 250. Saldo: " . formatear($saldo);
ingresar($saldo, 100);
echo "Ingreso de 100. Saldo: " . formatear($saldo);
// --- Retiradas (solo si hay saldo suficiente) ---
function retirar(&$saldo, $cantidad)
{
    if ($cantidad <= $saldo) {
        $saldo -= $cantidad;
        return true;
    } else {
        return false;
    }
}
if (retirar($saldo, 300)) {
    echo "Retirada de 300. Saldo: " . formatear($saldo);
} else {
    echo "Saldo insuficiente para retirar 300<br>";
}
if (retirar($saldo, 2000)) {
    echo "Retirada de 2000. Saldo: " . formatear($saldo);
} else {
    echo "Saldo insuficiente para retirar 2000<br>";
}
if (retirar($saldo, 50)) {
    echo "Retirada de 50. Saldo: " . formatear($saldo);
} else {
    echo "Saldo insuficiente para retirar 50<br>";
}
echo "<hr>";
// --- Comisión por transferencia ---
function calcularComision($importe)
{
    global $comision;
    return $importe * $comision;
}
function calcularComisionParametro($importe, $comision)
{
    return $importe * $comision;
}
$comision = 0.02;
$transf1 = 500;
echo "Transferencia de " . $transf1 . ": comisión " . formatear(calcularComision($transf1));
$transf2 = 1200;
echo "Transferencia de " . $transf2 . ": comisión " . formatear(calcularComisionParametro($transf2, $comision));
$comision = 0.05; // sube la comisión
$transf3 = 800;
echo "Transferencia de " . $transf3 . ": comisión " . formatear(calcularComision($transf3));
echo "<hr>";
// --- Intereses (interés simple; por defecto, 1 año) ---
function interes($capital, $anios = 1)
{
    return $capital * 0.03 * $anios;
}
$capital1 = 2000;
echo "Interés a 1 año de " . $capital1 . ": " . formatear(interes($capital1));
$capital2 = 5000;
echo "Interés a 1 año de " . $capital2 . ": " . formatear(interes($capital2));
$capital3 = 5000;
echo "Interés a 5 años de " . $capital3 . ": " . formatear(interes($capital3, 5));
?>