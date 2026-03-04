<?php

/*
Dado el array $numeros=[5,10,15,20,25]; , escribe un código 
que recorra el array y calcule la suma de todos sus elementos. 
Muestra el resultado de la suma.
*/

$numeros = [5, 10, 15, 20, 25];

$suma = 0;

// Recorremos el array y sumamos sus elementos
foreach ($numeros as $valor) {
    $suma += $valor;
}

// Mostramos el resultado
echo "La suma total es: " . $suma;
?>
