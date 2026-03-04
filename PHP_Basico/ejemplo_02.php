<?php
function imprimir($variable){
    echo $variable."<br/>";
}

$cadena1 = "Hola"; // asignamos "Hola" a cadena1
$cadena2 = ","; // asignamos una coma a cadena2
$cadena3 = "mundo"; // asignamos "mundo" a cadena3

// concatenamos cadena2 a cadena1
$cadena1 .= $cadena2;

imprimir($cadena1);

// mostramos cadena1 concatenada con un espacio y cadena3
echo $cadena1 . " " . $cadena3."<br/>";

$numero = 1;
$cadena = "Hola";
echo "El valor de número es $numero y el de cadena es $cadena<br/>";
echo "El valor de número es " . $numero . " y el de cadena es " . $cadena;
echo "<br/>"; // un salto de línea
echo "El valor de número es " . $numero . " <br/> y el de cadena es " . $cadena;
echo "<h3>El valor de número es $numero y el de cadena es $cadena</h3>";

$nombre = "Elena";
echo "Hola, $nombre. ¿Cómo estás hoy?<br/>";
echo 'Hola, $nombre. ¿Cómo estás hoy?<br/>';

$nombre = "Elena";
$numero = "1";
echo gettype($nombre) . "<br/>";
echo gettype($numero) . "<br/>";
?>