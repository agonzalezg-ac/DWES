<html>

<head>
    <title>Prueba</title>
</head>

<body>
    <?php
    header('Content-Type: text/html; charset=utf-8');
    function ejemplo($n)
    {
        if ($n = 0) {
            return 1;
        }
        echo $n;
        ejemplo($n - 1);
        echo $n;
    }
    ejemplo(3);
    ?>
</body>

</html>