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
        <label for="fecha">Fecha de Nacimiento:</label>
        <input type="text" id="fecha" name="fecha" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (isset($_POST['fecha'])) {
        $fecha = $_POST['fecha'] ?? '';
        function validarFechaNacimiento(string $fecha)
        {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha)) {
                [$d, $m, $a] = explode('/', $fecha);
                $existe = checkdate((int) $m, (int) $d, (int) $a);
                if ($existe) {
                    $nacimiento = DateTimeImmutable::createFromFormat('!d/m/Y', $fecha);
                    $hoy = new DateTimeImmutable('today');

                    if ($nacimiento > $hoy) {
                        $existe = false;
                    } else {
                        $diferencia = $nacimiento->diff($hoy);
                        if ($diferencia->format("%y") > 120) {
                            $existe = false;
                        }
                    }
                }
            } else {
                $existe = false;
            }
            return $existe;
        }
        if (validarFechaNacimiento($fecha)) {
            echo "Fecha de Nacimiento válida.";
        } else {
            echo "Fecha de Nacimiento no válida.";
        }
    }
    ?>
</body>

</html>