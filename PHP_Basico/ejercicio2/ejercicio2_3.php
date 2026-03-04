<?php

/*
Crea un script que muestre la fecha actual en el formato "dd-mm-aaaa". 
Luego, utiliza la función date() para mostrar el día de la semana 
correspondiente a la fecha actual.
*/

// Fecha actual en formato dd-mm-aaaa
$fecha = date("d-m-Y");

// Día de la semana (en inglés por defecto)
$diaSemana = date("l");

echo "<h2>Fecha y día de la semana</h2>";
echo "<p>Fecha actual: $fecha</p>";
echo "<p>Día de la semana: $diaSemana</p>";
?>
