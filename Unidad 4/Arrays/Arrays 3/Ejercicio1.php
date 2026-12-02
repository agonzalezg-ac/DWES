<?php
$tabla = [];

for ($i = 0; $i < 10; $i++) {
    for ($j = 0; $j < 10; $j++) {
        $tabla[$i][$j] = ($i + 1) * ($j + 1);
    }
}

echo "<table border='1'>";
foreach ($tabla as $fila) {
    echo "<tr>";
    foreach ($fila as $valor) {
        echo "<td>" . $valor . "</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>