<?php
// ===== PEQUEÑA TIENDA ONLINE =====
function saludar($nombre)
{
    return "Hola, " . $nombre . "<br>";
}
// --- Saludos a los clientes ---
$cliente1 = "Ana";
$cliente2 = "Luis";
$cliente3 = "Marta";
echo saludar($cliente1);
echo saludar($cliente2);
echo saludar($cliente3);
// --- Precios con IVA (21%) ---
function precioConIva($precio, $iva = 21)
{
    // echo $nombre; Da error ya que al ser una variable local habria que llamarla desde dentro de esta funcion. Una variable local es que solo se ves de esa función.
    $total = $precio + ($precio * $iva / 100);
    return $total;
}
$precioPan = 2;
$totalPan = precioConIva($precioPan);
echo "Pan: " . $totalPan . " euros<br>";
$precioLeche = 5;
$totalLeche = precioConIva($precioLeche);
echo "Leche: " . $totalLeche . " euros<br>";
$precioQueso = 12;
$totalQueso = precioConIva($precioQueso);
echo "Queso: " . $totalQueso . " euros<br>";
// Los productos de primera necesidad llevan IVA del 4%
$precioHarina = 3;
$totalHarina = precioConIva($precioHarina, 4);
echo "Harina: " . $totalHarina . " euros<br>";
echo "<hr>";
// --- Suma y producto de dos números ---
function operaciones($n1, $n2, &$suma, &$producto)
{
    $suma = $n1 + $n2;
    $producto = $n1 * $n2;
}
function opreacionesArray($n1, $n2)
{
    $suma = $n1 + $n2;
    $producto = $n1 * $n2;
    $array[] = [$suma, $producto];
    return $array;
}
$n1 = 4;
$n2 = 7;
$suma1 = 0;
$producto1 = 0;
operaciones($n1, $n2, $suma1, $producto1);
echo "Suma: " . $suma1 . " - Producto: " . $producto1 . "<br>";
$n3 = 10;
$n4 = 3;
$suma2 = 0;
$producto2 = 0;
operaciones($n3, $n4, $suma2, $producto2);
echo "Suma: " . $suma2 . " - Producto: " . $producto2 . "<br>";
// --- Contador de visitas ---
function incrementa(&$contador)
{
    $contador++;
}
$visitas = 0;
incrementa($visitas);
incrementa($visitas);
incrementa($visitas);
echo "Visitas: " . $visitas . "<br>";
$visitasOferta = 10;
incrementa($visitasOferta);
incrementa($visitasOferta);
echo "Visitas oferta: " . $visitasOferta . "<br>";
// --- Cafetería de la tienda ---
// Por defecto el café es "con leche"
function cafe($tipo = "con leche")
{
    return "Haciendo café " . $tipo . ".<br>";
}
echo cafe("con leche caliente");
echo cafe("con leche frio");
echo cafe("solo caliente");
echo cafe("cortado templado");
// --- Descuentos ---
function aplicarDescuento($precio)
{
    global $descuento;
    return $precio - ($precio * $descuento);
}

function aplicarDescuentoParam($precio, $descuento) //Yo prefiero esta funcion ya que para mi es mas facil no equivocarte al usar el descuento
{
    return $precio - ($precio * $descuento);
}

$descuento = 0.10;
$precioFinal1 = aplicarDescuento(100);
echo "Precio con descuento: " . $precioFinal1 . " euros<br>";
$descuento = 0.25;
$precioFinal2 = aplicarDescuento(80);
echo "Precio con descuento: " . $precioFinal2 . " euros<br>";
$precioFinal3 = aplicarDescuentoParam(50, $descuento);
echo "Precio con descuento: " . $precioFinal3 . " euros<br>";

function &contadorGlobal()
{
    static $contador = 0;
    return $contador;
}

$referenciaContador = &contadorGlobal();
echo "Contador inicial: " . contadorGlobal() . "<br>";
$referenciaContador = 25;
echo "Contador modificado desde fuera: " . contadorGlobal() . "<br>";
?>