<?php

/*
Crea un archivo PHP que realice operaciones aritméticas. Declara dos variables numéricas y 
realiza las operaciones de suma, resta, multiplicación y división, imprimiendo los resultados 
en la página.
*/

// Declaramos dos variables numéricas
$num1 = 20;
$num2 = 5;

// Operaciones aritméticas
$suma  = $num1 + $num2;
$resta = $num1 - $num2;
$multi = $num1 * $num2;

// Controlamos la división por cero
if ($num2 != 0) {
    $division = $num1 / $num2;
} else {
    $division = "Error: no se puede dividir entre 0";
}

// Mostramos los resultados en la página
echo "<h2>Operaciones aritméticas</h2>";
echo "<p>Número 1: $num1</p>";
echo "<p>Número 2: $num2</p>";

echo "<p>Suma: $num1 + $num2 = $suma</p>";
echo "<p>Resta: $num1 - $num2 = $resta</p>";
echo "<p>Multiplicación: $num1 × $num2 = $multi</p>";
echo "<p>División: $num1 ÷ $num2 = $division</p>";
?>
