<?php

/*
Crea una función llamada sumaNumeros() que pueda recibir una cantidad variable 
de números como parámetros y devuelva la suma de todos ellos. Utiliza el token 
... para manejar la lista variable de parámetros
*/

function sumaNumeros(...$numeros) {
    $suma = 0;

    foreach ($numeros as $n) {
        $suma += $n;
    }

    return $suma;
}

// Pruebas
echo sumaNumeros(1, 2, 3) . "<br/>";        // 6
echo sumaNumeros(10, 20, 30, 40) . "<br/>"; // 100
echo sumaNumeros() . "<br/>";              // 0
?>
