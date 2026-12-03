<?php
$prioridades = [
    'alta' => 0,
    'media' => 1,
    'baja' => 2,
];
$tareas = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tareas']) && is_string($_POST['tareas'])) {
        $jsonRecibido = $_POST['tareas'];
        $tareasRecibidas = json_decode($jsonRecibido, true);

        if (
            json_last_error() === JSON_ERROR_NONE
            && is_array($tareasRecibidas)
            && substr(ltrim($jsonRecibido), 0, 1) === '['
        ) {
            $ids = [];
            $indiceEsperado = 0;

            foreach ($tareasRecibidas as $indice => $tarea) {
                if (
                    $indice !== $indiceEsperado
                    || !is_array($tarea)
                    || !isset($tarea['id'], $tarea['texto'], $tarea['prioridad'])
                    || !is_int($tarea['id'])
                    || $tarea['id'] < 1
                    || !is_string($tarea['texto'])
                    || trim($tarea['texto']) === ''
                    || !is_string($tarea['prioridad'])
                    || !array_key_exists($tarea['prioridad'], $prioridades)
                    || isset($ids[$tarea['id']])
                ) {
                    $error = 'La lista de tareas recibida no es válida.';
                    $tareas = [];
                    break;
                }

                $ids[$tarea['id']] = true;
                $tareas[] = [
                    'id' => $tarea['id'],
                    'texto' => $tarea['texto'],
                    'prioridad' => $tarea['prioridad'],
                ];
                $indiceEsperado++;
            }
        } else {
            $error = 'No se pudo leer la lista de tareas.';
        }
    } else {
        $error = 'No se recibió la lista de tareas.';
    }

    if ($error === '' && isset($_POST['eliminar'])) {
        $idAEliminar = is_string($_POST['eliminar']) && ctype_digit($_POST['eliminar'])
            ? (int) $_POST['eliminar']
            : 0;
        $tareaEncontrada = false;

        foreach ($tareas as $indice => $tarea) {
            if ($tarea['id'] === $idAEliminar) {
                unset($tareas[$indice]);
                $tareaEncontrada = true;
                break;
            }
        }

        if ($tareaEncontrada) {
            $tareas = array_values($tareas);
        } else {
            $error = 'No se encontró la tarea que quieres eliminar.';
        }
    } elseif ($error === '' && isset($_POST['accion']) && $_POST['accion'] === 'anadir') {
        $texto = isset($_POST['texto']) && is_string($_POST['texto'])
            ? trim($_POST['texto'])
            : '';
        $prioridad = isset($_POST['prioridad']) && is_string($_POST['prioridad'])
            ? $_POST['prioridad']
            : '';

        if ($texto === '') {
            $error = 'El texto de la tarea no puede estar vacío.';
        } elseif (!array_key_exists($prioridad, $prioridades)) {
            $error = 'Selecciona una prioridad válida.';
        } else {
            $siguienteId = 1;
            foreach ($tareas as $tarea) {
                $siguienteId = max($siguienteId, $tarea['id'] + 1);
            }

            $tareas[] = [
                'id' => $siguienteId,
                'texto' => $texto,
                'prioridad' => $prioridad,
            ];
        }
    } elseif ($error === '') {
        $error = 'La acción solicitada no es válida.';
    }
}

usort($tareas, function ($a, $b) use ($prioridades) {
    $ordenA = $prioridades[$a['prioridad']];
    $ordenB = $prioridades[$b['prioridad']];

    if ($ordenA !== $ordenB) {
        return $ordenA < $ordenB ? -1 : 1;
    }

    if ($a['id'] === $b['id']) {
        return 0;
    }

    return $a['id'] < $b['id'] ? -1 : 1;
});

$conteo = [
    'alta' => 0,
    'media' => 0,
    'baja' => 0,
];
foreach ($tareas as $tarea) {
    $conteo[$tarea['prioridad']]++;
}

$tareasJson = htmlspecialchars(
    json_encode($tareas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT),
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de tareas</title>
</head>

<body>
    <h1>Lista de tareas</h1>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <h2>Añadir tarea</h2>
    <form method="post">
        <label for="texto">Tarea:</label>
        <input type="text" id="texto" name="texto" required>

        <label for="prioridad">Prioridad:</label>
        <select id="prioridad" name="prioridad" required>
            <option value="alta">Alta</option>
            <option value="media" selected>Media</option>
            <option value="baja">Baja</option>
        </select>

        <input type="hidden" name="tareas" value="<?= $tareasJson ?>">
        <button type="submit" name="accion" value="anadir">Añadir tarea</button>
    </form>

    <h2>Tareas</h2>
    <?php if ($tareas === []): ?>
        <p>No hay tareas.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">Tarea</th>
                    <th scope="col">Prioridad</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tareas as $tarea): ?>
                    <tr>
                        <td><?= htmlspecialchars($tarea['texto'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(ucfirst($tarea['prioridad']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="tareas" value="<?= $tareasJson ?>">
                                <button type="submit" name="eliminar" value="<?= $tarea['id'] ?>">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Resumen</h2>
    <p>Total de tareas: <?= count($tareas) ?></p>
    <ul>
        <li>Alta: <?= $conteo['alta'] ?></li>
        <li>Media: <?= $conteo['media'] ?></li>
        <li>Baja: <?= $conteo['baja'] ?></li>
    </ul>
</body>

</html>