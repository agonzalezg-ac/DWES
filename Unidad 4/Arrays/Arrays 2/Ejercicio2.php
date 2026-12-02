<?php
$visitas = [
    "lunes" => 300,
    "martes" => 186,
    "miércoles" =>
        190,
    "jueves" => 175,
    "viernes" => 240
];
$suma = 0;
$maximo = 0;
foreach ($visitas as $dia => $visita) {
    echo "El día " . $dia . " ha tenido " . $visita . " visitas.<br>";
    $suma += $visita;
    if ($maximo < $visita) {
        $maximo = $visita;
        $diaM = $dia;
    }
}
echo "Total de visitas: " . $suma;
echo "<br>Día con más visitas: " . $diaM;
?>