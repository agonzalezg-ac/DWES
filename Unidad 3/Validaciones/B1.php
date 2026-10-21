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
        <label for="dni">DNI:</label>
        <input type="text" id="dni" name="dni" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (isset($_POST['dni'])) {
        $dni = strtoupper($_POST['dni'] ?? '');

        function validarDNI(string $dni)
        {
            if (preg_match('/^[0-9]{8}[A-Z]$/', $dni)) {
                $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
                $esValido = $letras[intval(substr($dni, 0, 8)) % 23] === $dni[8];
            } else {
                $esValido = false;
            }
            return $esValido;
        }
        if (validarDNI($dni)) {
            echo "DNI válido.";
        } else {
            echo "DNI no válido.";
        }
    }
    ?>
</body>

</html>