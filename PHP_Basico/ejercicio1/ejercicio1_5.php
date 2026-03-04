<?php

/*
Crea un archivo PHP que utilice variables dinámicas. Define un saludo en 
diferentes idiomas (español, inglés e italiano) y utiliza una variable 
para elegir qué saludo mostrar. Usa la variable generada dinámicamente 
para imprimir el saludo correspondiente.
*/

// Saludos en distintos idiomas (variables normales)
$es = "¡Hola!";
$en = "Hello!";
$it = "Ciao!";

// Elegimos el idioma (cambia el valor a: "es", "en" o "it")
$idioma = "en";

// Variable dinámica: toma el valor de $idioma y apunta a $es, $en o $it
$saludoElegido = $$idioma;

// Mostramos el saludo correspondiente
echo "<h2>Saludos con variables dinámicas</h2>";
echo "<p>Idioma elegido: $idioma</p>";
echo "<p>Saludo: $saludoElegido</p>";
?>
