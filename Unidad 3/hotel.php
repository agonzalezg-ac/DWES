<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Datos con POST</title>
</head>

<body>
    <form method="post" action="">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" required>
        <label for="habitacionesi">Numero de habitaciones Individuales:</label>
        <input type="number" id="habitacionesi" name="habitacionesi" required>
        <label for="habitacionesd">Numero de habitaciones Dobles:</label>
        <input type="number" id="habitacionesd" name="habitacionesd" required>
        <label for="habitacioness">Numero de habitaciones Suite:</label>
        <input type="number" id="habitacioness" name="habitacioness" required>
        <label for="noches">Numero de noches:</label>
        <input type="number" id="noches" name="noches" required>
        <fieldset>
            <legend>Tipo de cliente:</legend>
            <input type="radio" id="cliente-normal" name="tipocliente" value="normal" required>
            <label for="cliente-normal">Normal</label>
            <input type="radio" id="cliente-fidelizado" name="tipocliente" value="fidelizado">
            <label for="cliente-fidelizado">Fidelizado</label>
        </fieldset>
        <label for="desayuno">Desayuno:</label>
        <select id="desayuno" name="desayuno">
            <option value="sin">Sin</option>
            <option value="basico">Básico</option>
            <option value="buffet">Buffet</option>
        </select>
        <input type="checkbox" id="late-checkout" name="late_checkout" value="si">
        <label for="late-checkout">Late checkout</label>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>