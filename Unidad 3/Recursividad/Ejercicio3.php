<?php
function misterio($n)
{
    if ($n == 0)
        return;
    echo $n;
    misterio($n - 1);
    echo $n;
}
misterio(3);
?>