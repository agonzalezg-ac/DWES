<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Validaciones</title>
</head>

<body>
    <form method="post" action="">
        <label for="postal">Codigo Postal:</label>
        <input type="number" id="postal" name="postal" required>
        <label for="matricula">Matricula:</label>
        <input type="text" id="matricula" name="matricula" required>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <label for="hora">Hora:</label>
        <input type="text" id="hora" name="hora" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (isset($_POST['postal'])) {
        $postal = $_POST['postal'] ?? '';
        if (preg_match('/^\d{5}$/', $postal)) {
            echo "Codigo Postal correcto.";
        } else {
            echo "Codigo Postal no válido.";
        }
    }
    if (isset($_POST['matricula'])) {
        $matricula = $_POST['matricula'] ?? '';
        if (preg_match('/^[0-9]{4}[A-Z]{3}$/', $matricula)) {
            echo "Matricula correcta.";
        } else {
            echo "Matricula no válida.";
        }
    }
    if (isset($_POST['nombre'])) {
        $nombre = $_POST['nombre'] ?? '';
        if (preg_match("/^[\p{L} '-]{2,40}$/u", $nombre)) {
            echo "Nombre correcto.";
        } else {
            echo "Nombre no válido.";
        }
    }
    if (isset($_POST['hora'])) {
        $hora = $_POST['hora'] ?? '';
        if (preg_match("/^\d{2}\:\d{2}$/", $hora)) {
            echo "Hora correcta.";
        } else {
            echo "Hora no válida.";
        }
    }
    ?>
</body>

</html>