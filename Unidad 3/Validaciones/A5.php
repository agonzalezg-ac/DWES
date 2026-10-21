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
        <label for="comentario">Comentario:</label>
        <input type="text" id="comentario" name="comentario" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (isset($_POST['comentario'])) {
        $comentario = htmlspecialchars($_POST['comentario']);
    }
    ?>
</body>

</html>