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
usort($libros, function ($a, $b) {
    return ($a["paginas"] <=> $b["paginas"])
        ?: ($a["titulo"] <=> $b["titulo"]);
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros ordenados</title>
</head>
<body>
    <h1>Libros ordenados por número de páginas</h1>
    <pre><?php print_r($libros); ?></pre>
</body>
</html>