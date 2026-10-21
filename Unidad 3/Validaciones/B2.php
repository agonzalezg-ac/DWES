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
        <label for="fecha">Fecha:</label>
        <input type="text" id="fecha" name="fecha" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (isset($_POST['fecha'])) {
        $fecha = $_POST['fecha'] ?? '';

        function validarFecha(string $fecha)
        {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha)) {
                [$d, $m, $a] = explode('/', $fecha);
                $existe = checkdate((int) $m, (int) $d, (int) $a);
            } else {
                $existe = false;
            }
            return $existe;
        }
        if (validarFecha($fecha)) {
            echo "Fecha válida.";
        } else {
            echo "Fecha no válida.";
        }
    }
    ?>
</body>

</html>