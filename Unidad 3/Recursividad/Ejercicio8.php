<?php
function maximo($arr, $n)
{
    if ($n <= 0) {
        return null;
    }

    if ($n === 1) {
        return $arr[0];
    }

    $maximoAnterior = maximo($arr, $n - 1);
    return $arr[$n - 1] > $maximoAnterior ? $arr[$n - 1] : $maximoAnterior;
}
echo maximo([4, 9, 2, 7], 4);
?>