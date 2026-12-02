<?php
$clase1 = ["Jon", "Ane", "Miren", "Aitor"];
$clase2 = ["Ane", "Begoña", "Aitor", "Zaloa"];

$todos = array_values(array_unique(array_merge($clase1, $clase2)));
$enAmbas = array_values(array_intersect($clase1, $clase2));
$soloPrimera = array_values(array_diff($clase1, $clase2));

echo "<pre>";
echo "Todos los nombres sin repetir:\n";
print_r($todos);
echo "\nNombres en las dos clases:\n";
print_r($enAmbas);
echo "\nNombres solo en la primera clase:\n";
print_r($soloPrimera);
echo "</pre>";
?>