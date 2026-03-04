<?php

/*
Crea una función llamada saludo() que reciba un nombre como parámetro y devuelva 
un mensaje de bienvenida. Si no se pasa ningún nombre, la función de devolver 
"¡Hola, visitante!"
*/

function saludo($nombre = "visitante") {
    $nombre = trim($nombre);
    if ($nombre === "") $nombre = "visitante";
    return "¡Hola, $nombre!";
}

// Pruebas
echo saludo("Ana") . "<br/>";
echo saludo() . "<br/>";   // usa "visitante"
?>
