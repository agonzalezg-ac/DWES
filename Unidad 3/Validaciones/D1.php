<?php

header('Content-Type: text/html; charset=utf-8');

$errores = [];
$valores = [
    'nombre' => '',
    'email' => '',
    'telefono' => '',
    'dni' => '',
    'postal' => '',
    'fecha' => '',
];

$registroCorrecto = false;

$escapar = static fn(string $valor): string =>
    htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $obtenerTexto = static fn(string $campo): string =>
        isset($_POST[$campo]) && is_string($_POST[$campo])
            ? trim($_POST[$campo])
            : '';

    foreach ($valores as $campo => $valor) {
        $valores[$campo] = $obtenerTexto($campo);
    }

    $nombre = $valores['nombre'];
    $email = $valores['email'];
    $telefono = $valores['telefono'];
    $dni = strtoupper($valores['dni']);
    $postal = $valores['postal'];
    $fecha = $valores['fecha'];

    $contrasena = isset($_POST['contrasena']) && is_string($_POST['contrasena'])
        ? $_POST['contrasena']
        : '';
    $repetirContrasena = isset($_POST['repetir_contrasena']) && is_string($_POST['repetir_contrasena'])
        ? $_POST['repetir_contrasena']
        : '';

    $valores['dni'] = $dni;

    if (!preg_match("/\A[\p{L} '-]{2,40}\z/u", $nombre)) {
        $errores[] = 'El nombre debe tener entre 2 y 40 caracteres y contener solo letras, espacios, apóstrofos o guiones.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no es válido.';
    }

    if (!preg_match('/\A[679][0-9]{8}\z/', $telefono)) {
        $errores[] = 'El teléfono debe ser un número español de 9 cifras que empiece por 6, 7 o 9.';
    }

    if (preg_match('/\A[0-9]{8}[A-Z]\z/', $dni)) {
        $letrasDni = 'TRWAGMYFPDXBNJZSQVHLCKE';
        $letraCorrecta = $letrasDni[(int) substr($dni, 0, 8) % 23];

        if ($dni[8] !== $letraCorrecta) {
            $errores[] = 'La letra del DNI no es correcta.';
        }
    } else {
        $errores[] = 'El DNI debe tener 8 números y una letra.';
    }

    if (!preg_match('/\A[0-9]{5}\z/', $postal)) {
        $errores[] = 'El código postal debe tener 5 cifras.';
    }

    if (preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $fecha, $partes)) {
        if (!checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])) {
            $errores[] = 'La fecha de nacimiento no existe.';
        }
    } else {
        $errores[] = 'La fecha de nacimiento no es válida.';
    }

    if (!preg_match('/\A(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?s:.{8,})\z/u', $contrasena)) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.';
    }

    if ($contrasena !== $repetirContrasena) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    $registroCorrecto = empty($errores);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro</title>
</head>
<body>
    <h1>Formulario de registro</h1>

    <?php if ($registroCorrecto): ?>
        <p>Bienvenido/a, <?= $escapar($valores['nombre']) ?>. El registro es correcto.</p>
    <?php else: ?>

        <?php if ($errores !== []): ?>
            <div role="alert">
                <p>Se han encontrado estos errores:</p>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?= $escapar($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required
                   value="<?= $escapar($valores['nombre']) ?>">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required
                   value="<?= $escapar($valores['email']) ?>">

            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" required
                   value="<?= $escapar($valores['telefono']) ?>">

            <label for="dni">DNI:</label>
            <input type="text" id="dni" name="dni" required
                   value="<?= $escapar($valores['dni']) ?>">

            <label for="postal">Código postal:</label>
            <input type="text" id="postal" name="postal" required
                   value="<?= $escapar($valores['postal']) ?>">

            <label for="fecha">Fecha de nacimiento:</label>
            <input type="date" id="fecha" name="fecha" required
                   value="<?= $escapar($valores['fecha']) ?>">

            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>

            <label for="repetir_contrasena">Repetir contraseña:</label>
            <input type="password" id="repetir_contrasena" name="repetir_contrasena" required>

            <button type="submit">Enviar</button>
        </form>
    <?php endif; ?>
</body>
</html>