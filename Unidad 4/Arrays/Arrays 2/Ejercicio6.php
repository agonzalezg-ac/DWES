<?php
$frase = "Hola mundo";
$palabras = explode(" ", $frase);
$palabraMasLarga = $palabras[0];

foreach ($palabras as $palabra) {
    if (strlen($palabra) > strlen($palabraMasLarga)) {
        $palabraMasLarga = $palabra;
    }
}

$fraseInvertida = implode(" ", array_reverse($palabras));
$contienePHP = in_array("PHP", $palabras, true);

echo "Frase: " . $frase . "<br>";
echo "Número de palabras: " . count($palabras) . "<br>";
echo "Palabra más larga: " . $palabraMasLarga . "<br>";
echo "Frase al revés: " . $fraseInvertida . "<br>";
echo $contienePHP ? "Contiene PHP" : "No contiene PHP";
?>