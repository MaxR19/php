<?php

/*
Practica la concatenación de cadenas. Crea un archivo PHP que declare varias variables de cadena, 
concaténalas utilizando el operador punto y muestra el resultado en la página.
*/

// Declaramos varias variables de cadena
$nombre = "Ana";
$apellido = "García";
$ciudad = "Madrid";
$mensaje = "¡Bienvenida!";

// Concatenamos usando el operador punto (.)
$textoCompleto = $mensaje . " Me llamo " . $nombre . " " . $apellido . " y vivo en " . $ciudad . ".";

// Mostramos el resultado en la página
echo "<h2>Concatenación de cadenas</h2>";
echo "<p>" . $textoCompleto . "</p>";
?>
