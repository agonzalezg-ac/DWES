<?php
function esPalindromo($s)
{
    $texto = $s;
    if (strlen($s) <= 0) {
        return $s;
    }
    return substr($s, -1) . esPalindromo(substr($s, 0, -1));
}
echo esPalindromo("php");
?>