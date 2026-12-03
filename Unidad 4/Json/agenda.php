<?php
$contactos = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['contactos']) && is_string($_POST['contactos'])) {
        $contactosRecibidos = @unserialize($_POST['contactos'], ['allowed_classes' => false]);

        if (is_array($contactosRecibidos)) {
            foreach ($contactosRecibidos as $contacto) {
                if (
                    !is_array($contacto)
                    || !isset($contacto['nombre'], $contacto['telefono'])
                    || !is_string($contacto['nombre'])
                    || !is_string($contacto['telefono'])
                ) {
                    $error = 'La agenda recibida no es válida.';
                    $contactos = [];
                    break;
                }

                $contactos[] = [
                    'nombre' => $contacto['nombre'],
                    'telefono' => $contacto['telefono'],
                ];
            }
        } else {
            $error = 'No se pudo leer el contenido de la agenda.';
        }
    } else {
        $error = 'No se recibió el contenido de la agenda.';
    }

    $nombre = isset($_POST['nombre']) && is_string($_POST['nombre'])
        ? trim($_POST['nombre'])
        : '';
    $telefono = isset($_POST['telefono']) && is_string($_POST['telefono'])
        ? trim($_POST['telefono'])
        : '';

    if ($error === '') {
        if ($nombre !== '' && $telefono !== '') {
            $contactos[] = [
                'nombre' => $nombre,
                'telefono' => $telefono,
            ];
        } else {
            $error = 'Escribe un nombre y un teléfono.';
        }
    }
}

$contactosSerializados = htmlspecialchars(serialize($contactos), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de contactos</title>
</head>

<body>
    <h1>Agenda de contactos</h1>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="telefono">Teléfono:</label>
        <input type="tel" id="telefono" name="telefono" required>

        <input type="hidden" name="contactos" value="<?= $contactosSerializados ?>">
        <button type="submit">Añadir contacto</button>
    </form>

    <h2>Contactos</h2>
    <?php if ($contactos === []): ?>
        <p>La agenda está vacía.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($contactos as $contacto): ?>
                <li>
                    <?= htmlspecialchars($contacto['nombre'], ENT_QUOTES, 'UTF-8') ?>:
                    <?= htmlspecialchars($contacto['telefono'], ENT_QUOTES, 'UTF-8') ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>

</html>
