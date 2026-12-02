<?php
$notas = [
    "Jon" => [6, 7, 8],
    "Ane" => [9, 8, 10],
    "Miren" => [4, 6, 5],
    "Aitor" => [7, 5, 6],
];
$media = 0;
$suma = 0;
$sumaE1 = 0;
$sumaE2 = 0;
$sumaE3 = 0;
$mediaE1 = 0;
$mediaE2 = 0;
$mediaE3 = 0;
$contadorE = 0;
$contador = 0;
$max = 0;
$nombreM = "";
foreach ($notas as $nombre => $notasAlumno) {
    $sumaE1 += $notasAlumno[0];
    $sumaE2 += $notasAlumno[1];
    $sumaE3 += $notasAlumno[2];
    foreach ($notasAlumno as $nota) {
        $suma += $nota;
        $contador++;
    }
    $media = $suma / $contador;
    if ($media > $max) {
        $max = $media;
        $nombreM = $nombre;
    }
    $suma = 0;
    $contador = 0;
    echo "La media de $nombre es: " . number_format($media, 2) . "<br>";
}
$mediaE1 = $sumaE1 / count($notas);
$mediaE2 = $sumaE2 / count($notas);
$mediaE3 = $sumaE3 / count($notas);
echo "La media de la primera evaluación es: " . number_format($mediaE1, 2) . "<br>";
echo "La media de la segunda evaluación es: " . number_format($mediaE2, 2) . "<br>";
echo "La media de la tercera evaluación es: " . number_format($mediaE3, 2) . "<br>";
echo "El alumno con la media más alta es: $nombreM con una media de: " . number_format($max, 2) . "<br>";
?>