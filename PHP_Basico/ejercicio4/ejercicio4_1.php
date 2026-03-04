<?php

/*
Crea un array vacío y agrega cinco números consecutivos (del 1 al 5) 
al array de forma dinámica usando el operador []. Luego, muestra el 
contenido del array utilizando un bucle foreach
*/

// 1) Creamos un array vacío
$numeros = [];

// 2) Agregamos números del 1 al 5 de forma dinámica usando []
for ($i = 1; $i <= 5; $i++) {
    $numeros[] = $i;
}

// 3) Mostramos el contenido con foreach
echo "<h2>Contenido del array</h2>";
foreach ($numeros as $valor) {
    echo "<p>$valor</p>";
}
?>
