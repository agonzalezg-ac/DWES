<?php
$cursos = [
    "curso1" => ["Jon", "Ane", "Miren"],
    "curso2" => ["Begoña", "Beatriz", "Carmen"]
];

$buscar = "Carmen";
$encontrado = false;

foreach ($cursos as $curso => $alumnos) {
    $posicion = array_search($buscar, $alumnos, true);

    if ($posicion !== false) {
        echo htmlspecialchars($buscar) . " está en " . htmlspecialchars($curso)
            . ", posición " . ($posicion + 1) . ".";
        $encontrado = true;
        break;
    }
}

if (!$encontrado) {
    echo "No encontrado";
}
?>