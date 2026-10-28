<?php
function invertir($texto)
{
    if (strlen($texto) <= 0) {
        return $texto;
    }

    return substr($texto, -1) . invertir(substr($texto, 0, -1));
}
echo invertir("daw");
?>