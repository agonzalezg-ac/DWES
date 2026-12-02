<?php
$semana = ["lunes", "martes", "miércoles", "jueves", "viernes", "sábado", "domingo"];

reset($semana);
echo "Primer día: " . current($semana) . "<br>";

end($semana);
echo "Último día: " . current($semana) . "<br>";

prev($semana);
echo "Penúltimo día: " . current($semana) . "<br>";
echo "Posición (clave): " . key($semana);
?>