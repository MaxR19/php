<?php

/*
Crea una función llamada duplicarValor() que reciba una variable por referencia 
y multiplique su valor por 2. El cambio debe reflejarse fuera de la función
*/

function duplicarValor(&$valor) {
    $valor *= 2;
}

// Prueba
$numero = 10;
duplicarValor($numero);

echo $numero; // 20
?>
