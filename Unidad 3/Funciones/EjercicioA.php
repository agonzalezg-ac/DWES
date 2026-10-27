<?php
// ===== NOTAS DE LA CLASE DE DAW =====
// --- Media de cada alumno ---
function media($n1, $n2, $n3)
{
    $media = ($n1 + $n2 + $n3) / 3;
    return $media;
}
$ana1 = 7;
$ana2 = 5;
$ana3 = 9;
echo "Ana: " . media($ana1, $ana2, $ana3) . "<br>";
$luis1 = 4;
$luis2 = 6;
$luis3 = 5;
echo "Luis: " . media($luis1, $luis2, $luis3) . "<br>";
$marta1 = 3;
$marta2 = 4;
$marta3 = 2;
echo "Marta: " . media($marta1, $marta2, $marta3) . "<br>";
$pablo1 = 8;
$pablo2 = 8;
$pablo3 = 10;
echo "Pablo: " . media($pablo1, $pablo2, $pablo3) . "<br>";
echo "<hr>";
// --- Aprobado o suspenso (nota mínima: 5) ---
function resultado($nombre, $media, $minimo = 5)
{
    if ($minimo === 4) {
        if ($media >= $minimo) {
            return $nombre . " (recuperación): aprobado<br>";
        } else {
            return $nombre . " (recuperación): suspenso<br>";
        }
    } else {
        if ($media >= $minimo) {
            return $nombre . ": aprobado<br>";
        } else {
            return $nombre . ": suspenso<br>";
        }
    }
}
echo resultado("Ana", media($ana1, $ana2, $ana3));
echo resultado("Luis", media($luis1, $luis2, $luis3));
echo resultado("Marta", media($marta1, $marta2, $marta3));
echo resultado("Pablo", media($pablo1, $pablo2, $pablo3));
// En la recuperación la nota mínima es 4
echo resultado("Marta", media($marta1, $marta2, $marta3), 4);
echo "<hr>";
// --- Contadores ---
function incrementa(&$contador)
{
    $contador++;
}
$aprobados = 0;
$suspensos = 0;
incrementa($aprobados); // Ana
incrementa($aprobados); // Luis
incrementa($suspensos); // Marta
incrementa($aprobados); // Pablo
echo "Aprobados: " . $aprobados . " - Suspensos: " . $suspensos . "<br>";
echo "<hr>";
// --- Intercambiar dos notas ---
function intercambiar(&$a, &$b)
{
    $aux = $a;
    $a = $b;
    $b = $aux;
}
$notaX = 3;
$notaY = 9;
echo "Antes: " . $notaX . " y " . $notaY . "<br>";
intercambiar($notaX, $notaY);
echo "Después: " . $notaX . " y " . $notaY . "<br>";
$notaP = 6;
$notaQ = 2;
echo "Antes: " . $notaP . " y " . $notaQ . "<br>";
intercambiar($notaP, $notaQ);
echo "Después: " . $notaP . " y " . $notaQ . "<br>";
?>