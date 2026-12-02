<?php
$datos = [
    'nombre' => 'Ana',
    'edad' => 20,
    'notas' => [7.5, 8, 9.2],
];

$json = json_encode($datos);
echo '<pre>' . $json . '</pre>';

$datosDecodificados = json_decode($json, true);
$media = array_sum($datosDecodificados['notas']) / count($datosDecodificados['notas']);

echo 'Nombre: ' . $datosDecodificados['nombre'] . '<br>';
echo 'Media de las notas: ' . $media;
?>