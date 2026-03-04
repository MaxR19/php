<?php

/*
Dado el array $colores = ["rojo", "verde", "amarillo", "morado"];, escribe un código que 
busque si el color "azul" está en el array. Si lo encuentra, muestra un mensaje que diga 
"El color azul está en el array"; de lo contrario muestra "El color azul no está en el array".
*/

$colores = ["rojo", "verde", "amarillo", "morado"];

if (in_array("azul", $colores)) {
    echo "El color azul está en el array";
} else {
    echo "El color azul no está en el array";
}
?>
