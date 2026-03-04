<!doctype html>
<html>
<head>    
    <meta charset="UTF-8">   
    <title>Ejemplo 01</title>
</head>
<body>   
    <h1>Mi primera página PHP</h1>
</body>
</html>
<?php
function imprimir($variable){
    echo $variable."<br/>";
}

$c = 0;
imprimir($c);
$a = 2;
$b = 3;
$c = $a ** $b; // se guarda en c el valor de a elevado a b
imprimir($c);

$a = 1;
$b = "Hola";

$a++; // equivale a $a = $a + 1
imprimir($a);
$a--; // equivale a $a = $a - 1
imprimir($a);
$a += 2; // equivale a $a = $a + 2
imprimir($a);
$a *= 5; // equivale a $a = $a * 5
imprimir($a);

$cadena1 = "Hola"; // asignamos "Hola" a cadena1
$cadena2 = ","; // asignamos una coma a cadena2
$cadena3 = "mundo"; // asignamos "mundo" a cadena3

// concatenamos cadena2 a cadena1
$cadena1 .= $cadena2;

imprimir($cadena1);

// mostramos cadena1 concatenada con un espacio y cadena3
echo $cadena1 . " " . $cadena3;

$numero = 1;
$cadena = "Hola";
echo "El valor de número es $numero y el de cadena es $cadena";
echo "El valor de número es " . $numero . " y el de cadena es " . $cadena;
echo "<br/>"; // un salto de línea
echo "El valor de número es " . $numero . " <br/> y el de cadena es " . $cadena;
echo "<h3>El valor de número es $numero y el de cadena es $cadena</h3>";

?>