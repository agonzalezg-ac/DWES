<?php
$libros = [
    [
        "titulo" => "Don Quijote de la Mancha",
        "autor" => "Miguel de Cervantes",
        "anio" => 1605,
        "paginas" => 863,
    ],
    [
        "titulo" => "Orgullo y prejuicio",
        "autor" => "Jane Austen",
        "anio" => 1813,
        "paginas" => 432,
    ],
    [
        "titulo" => "Frankenstein",
        "autor" => "Mary Shelley",
        "anio" => 1818,
        "paginas" => 280,
    ],
    [
        "titulo" => "Cien años de soledad",
        "autor" => "Gabriel García Márquez",
        "anio" => 1967,
        "paginas" => 471,
    ],
    [
        "titulo" => "La ciudad y los perros",
        "autor" => "Mario Vargas Llosa",
        "anio" => 1963,
        "paginas" => 448,
    ],
];

$totalPaginas = 0;
$libroMasAntiguo = $libros[0];

foreach ($libros as $libro) {
    $totalPaginas += $libro["paginas"];

    if ($libro["anio"] < $libroMasAntiguo["anio"]) {
        $libroMasAntiguo = $libro;
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de libros</title>
</head>
<body>
    <h1>Listado de libros</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>Año</th>
                <th>Páginas</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($libros as $libro): ?>
                <tr>
                    <td><?= htmlspecialchars($libro["titulo"]) ?></td>
                    <td><?= htmlspecialchars($libro["autor"]) ?></td>
                    <td><?= $libro["anio"] ?></td>
                    <td><?= $libro["paginas"] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Número total de páginas: <strong><?= $totalPaginas ?></strong></p>
    <p>El libro más antiguo es <strong><?= htmlspecialchars($libroMasAntiguo["titulo"]) ?></strong>
    (<?= $libroMasAntiguo["anio"] ?>), de <?= htmlspecialchars($libroMasAntiguo["autor"]) ?>.</p>
</body>
</html>