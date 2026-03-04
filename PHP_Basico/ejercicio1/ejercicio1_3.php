<?php

/*
Define y utiliza constantes en PHP. Crea un archivo que defina una constante PI con el valor de 
3,14159. Luego crea una variable para el radio de un circulo y calcula la longitud de la 
circunferencia utilizando la fórmula longitud = 2 * PI * radio. Imprime el resultado.
*/

// Definimos la constante PI
define("PI", 3.14159);

// Radio del círculo
$radio = 7;

// Cálculo de la longitud de la circunferencia: L = 2 * PI * radio
$longitud = 2 * PI * $radio;

// Mostramos el resultado
echo "<h2>Cálculo de la longitud de una circunferencia</h2>";
echo "<p>Radio: $radio</p>";
echo "<p>Longitud: 2 * " . PI . " * $radio = $longitud</p>";
?>
