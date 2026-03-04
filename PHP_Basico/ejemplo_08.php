<?php
$array = array(10, 5, 8, 14, 25);
$array[5] = 50; // crea la posición 5 y guarda el valor 50
$array[] = 30; // crea la posición siguiente a la última (en este caso, la 5)
$nombre = array();
$valor = $array[3]; // guardará el valor 14 en la variable 
$valorecho $array[0]; // mostrará el valor 10
for ($posicion = 0; $posicion < count($array); $posicion++) {    
		echo "Posición: $posicion Contenido: $array[$posicion] <br/>";
}
?>