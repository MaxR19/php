<?php

/*
Crea un array asociativo con tres pares clave-valor que representen nombres de personas y sus 
edades. Luego recorre el array usando un bucle foreach y muestra tanto el nombre como la edad 
de cada persona.
*/

// Array asociativo: nombre => edad
$personas = [
    "Ana"   => 22,
    "Luis"  => 30,
    "Marta" => 18
];

// Recorremos y mostramos nombre y edad
echo "<h2>Edades de las personas</h2>";

foreach ($personas as $nombre => $edad) {
    echo "<p>$nombre tiene $edad años.</p>";
}
?>
