<?php
function suma($n)
{
    if ($n <= 0) {
        return 0;
    }

    return $n + suma($n - 1);
}
echo suma(5);
?>