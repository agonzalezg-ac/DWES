<?php
$a = [5, 3, 8, 1];
//Ordenar el array de menor a mayor
$b = sort($a);
//Le da la vuelta al array
$c = array_reverse($a);
//Introduce un elemento al final del array
array_push($a, 10);
//Elimina el 2 elemento del array y lo devuelve
$d = array_slice($a, 1, 2);
//Elimina el último elemento del array y lo devuelve
$e = array_pop($a);
echo $a . "<br>";
echo $b . "<br>";
echo $c . "<br>";
echo $d . "<br>";
echo $e . "<br>";
?>