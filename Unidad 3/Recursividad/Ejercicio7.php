<?php
function esPalindromo($s)
{
    if (strlen($s) <= 1) {
        return true;
    }

    if ($s[0] !== $s[strlen($s) - 1]) {
        return false;
    }

    return esPalindromo(substr($s, 1, -1));
}

echo esPalindromo("reconocer") ? "true" : "false";
?>