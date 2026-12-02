<?php
$temp = [18, 21, 25, 19, 23, 27, 22];
$max = 0;
$min = 100000000;
$suma = 0;
$contador = 0;
foreach ($temp as $indice => $valor) {
    echo "Día " . ($indice + 1) . ": " . $valor . " oC<br>";
    if ($valor > $max) {
        $max = $valor;
    }
    if ($valor < $min) {
        $min = $valor;
    }
    $suma += $valor;
    $contador++;
}
$media = $suma / $contador;
echo "Media: " . $media . "<br>";
echo "Máxima: " . $max . "<br>";
echo "Mínima: " . $min . "<br>";
?>