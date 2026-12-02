<?php
$alumno = [
    "Nombre" => "Ane",
    "Apellidos" => "Etxeberria",
    "Edad" => "20",
    "Ciclo" => "DAW",
    "Curso" => "2º"
];

echo $alumno["nombre"] . " " . $alumno["apellidos"] .
    " tiene " . $alumno["edad"] . " años y estudia " .
    $alumno["curso"] . ".º de " . $alumno["ciclo"] . "<br>";

echo "{$alumno['nombre']} {$alumno['apellidos']} tiene " .
    "{$alumno['edad']} años y estudia {$alumno['curso']}.º de {$alumno['ciclo']}";
?>