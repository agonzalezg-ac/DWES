<?php
function aBinario($n)
{
    if ($n < 2) {
        return (string) $n;
    }

    return aBinario(intdiv($n, 2)) . ($n % 2);
}

echo aBinario(10);
?>