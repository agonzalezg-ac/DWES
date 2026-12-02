<?php
$matriz = [
    [1, 2, 3],
    [4, 5, 6],
];

$transpuesta = [];

for ($columna = 0; $columna < count($matriz[0]); $columna++) {
    $filaNueva = [];

    for ($fila = 0; $fila < count($matriz); $fila++) {
        $filaNueva[] = $matriz[$fila][$columna];
    }

    $transpuesta[] = $filaNueva;
}

function mostrarMatriz($matriz)
{
    echo "<table border=\"1\">";

    foreach ($matriz as $fila) {
        echo "<tr>";

        foreach ($fila as $valor) {
            echo "<td>" . htmlspecialchars((string) $valor) . "</td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Matriz transpuesta</title>
</head>
<body>
    <h1>Matrices</h1>

    <h2>Matriz original (2 filas y 3 columnas)</h2>
    <?php mostrarMatriz($matriz); ?>

    <h2>Matriz transpuesta (3 filas y 2 columnas)</h2>
    <?php mostrarMatriz($transpuesta); ?>
</body>
</html>