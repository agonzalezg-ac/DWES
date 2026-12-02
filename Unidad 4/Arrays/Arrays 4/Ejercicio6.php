<?php
$adoptados = ["Luna", "Toby"];
$pendientes = ["Bruno", "Coco"];
$nuevos = ["Kira"];

$perros = [...$adoptados, ...$pendientes, ...$nuevos];

function listar(...$nombres)
{
    $cantidad = count($nombres);

    if ($cantidad === 0) {
        return "";
    }

    if ($cantidad === 1) {
        return $nombres[0];
    }

    if ($cantidad === 2) {
        return $nombres[0] . " y " . $nombres[1];
    }

    $ultimo = array_pop($nombres);
    return implode(", ", $nombres) . " y " . $ultimo;
}

echo listar(...$perros);
?>