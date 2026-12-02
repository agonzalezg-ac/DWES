<?php
$datos = [
    'nombre' => 'Ana',
    'edad' => 20,
    'notas' => [7.5, 8, 9.2],
];

$datosSerializados = serialize($datos);
echo 'Cadena serialize: ' . $datosSerializados . '<br>';
echo 'Longitud: ' . strlen($datosSerializados) . '<br><br>';

$datosJson = json_encode($datos);
echo 'Cadena json_encode: ' . $datosJson . '<br>';
echo 'Longitud: ' . strlen($datosJson) . '<br><br>';

$datosRecuperados = unserialize($datosSerializados);
if ($datosRecuperados == $datos) {
    echo 'El array recuperado con unserialize es igual al original.<br>';
} else {
    echo 'El array recuperado con unserialize no es igual al original.<br>';
}

$datosRecuperadosJson = json_decode($datosJson, true);
if ($datosRecuperadosJson == $datos) {
    echo 'El array recuperado con json_decode es igual al original.';
} else {
    echo 'El array recuperado con json_decode no es igual al original.';
}
?>