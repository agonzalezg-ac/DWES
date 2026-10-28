<?php
function sumaDigitos(int $n)
{
    if ($n < 10) {
        return $n;
    }

    return ($n % 10) + sumaDigitos($n / 10);
}
echo sumaDigitos(1234);
?>