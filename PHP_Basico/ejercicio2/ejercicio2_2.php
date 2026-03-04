<?php

/*
Escribe un script que declare una cadena con el texto "Hola Mundo". Utiliza 
al menos tres funciones de cadenas diferentes (como strtoupper(), strtolower(), 
strlen() y strpos() para manipular la cadena y muestra los resultados de cada 
operacion.
*/

$texto = "Hola Mundo";

// 1) strtoupper(): convierte a mayúsculas
$mayusculas = strtoupper($texto);

// 2) strtolower(): convierte a minúsculas
$minusculas = strtolower($texto);

// 3) strlen(): longitud de la cadena
$longitud = strlen($texto);

// 4) strpos(): posición de una palabra (por ejemplo "Mundo")
$posicion = strpos($texto, "Mundo"); // devuelve 5 (empieza a contar desde 0)

// Mostramos resultados
echo "<h2>Funciones de cadenas en PHP</h2>";

echo "<p>Texto original: $texto</p>";
echo "<p>strtoupper(): $mayusculas</p>";
echo "<p>strtolower(): $minusculas</p>";
echo "<p>strlen(): $longitud</p>";
echo "<p>strpos('Mundo'): $posicion</p>";
?>
