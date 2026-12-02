<?php
$edades = ["Jon" => 21, "Ane" => 19, "Miren" => 23, "Aitor" => 20];
$edadAscendente = $edades;
asort($edadAscendente);
$edadDescendente = $edades;
arsort($edadDescendente);
$nombreAscendente = $edades;
ksort($nombreAscendente);
$nombreDescendente = $edades;
krsort($nombreDescendente);

echo "\nEdades de menor a mayor:\n";
print_r($edadAscendente);
echo "\nEdades de mayor a menor:\n";
print_r($edadDescendente);
echo "\nNombres de la A a la Z:\n";
print_r($nombreAscendente);
echo "\nNombres de la Z a la A:\n";
print_r($nombreDescendente);
?>