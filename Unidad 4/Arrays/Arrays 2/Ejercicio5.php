<?php
$alumno = [
    "nombre" => "Ane",
    "apellido1" => "Etxeberria",
    "apellido2" => "García"
];
$tilde = [
    "á",
    "é",
    "í",
    "ó",
    "ú",
    "ñ"
];
$sinTilde = [
    "a",
    "e",
    "i",
    "o",
    "u",
    "n"
];

$usuario = strtolower(
    substr($alumno["nombre"], 0, 1)
    . $alumno["apellido1"]
    . substr($alumno["apellido2"], 0, 1)
);
$usuario = str_replace($tilde, $sinTilde, $usuario);

echo $usuario . "@ikasle.eus";
?>