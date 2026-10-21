<?php
if (isset($_POST["nombre"], $_POST["email"], $_POST["edad"])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $edad = $_POST['edad'];
    if (preg_match("/^[\p{L} '-]{2,40}$/u", $nombre)) {
        echo "Nombre incorrecto";
        $correcto = false;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email incorrecto";
        $correcto = false;
    }
    if (!filter_var($edad, FILTER_VALIDATE_INT) && ($edad < 0 || $edad > 120)) {
        echo "Edad incorrecta";
        $correcto = false;
    }
    if ($correcto) {
        $sql = "INSERT INTO usuarios (nombre, email, edad)
        VALUES ('$nombre', '$email', $edad)";
        $conexion->query($sql);
        echo "Bienvenido, " . $nombre;
    }
}
?>