<?php

function bienvenida() {
		echo "¡Hola, mundo!<br/>";
}
bienvenida(); // Esta línea llama a la función
Bienvenida(); // PHP es flexible con mayúsculas y minúsculas


function bienvenida2($idioma) {
		if ($idioma == "es") {
				echo "¡Hola, mundo!<br/>";
		} elseif ($idioma == "en") {
				echo "Hello, world!<br/>";
		} else {
				echo "Lo siento, no reconozco el idioma.<br/>";
		}
}

bienvenida2("es");
bienvenida2("en");


function bienvenida3($idioma) {
		if ($idioma == "es") { 
				$mensaje = "¡Hola, mundo!<br/>";
		} elseif ($idioma == "en") {
				$mensaje = "Hello, world!<br/>";
		} else {
				$mensaje = "Lo siento, no reconozco el idioma.<br/>";
		}
		
		return $mensaje;
}

$mensajeRecibido = bienvenida3("es");
echo $mensajeRecibido;
echo bienvenida("en");


function bienvenida4(string $sujeto = "a todos"): string {
		return "¡Hola " . $sujeto . "!<br/>";
}

echo bienvenida4();
echo bienvenida4("Jaime");


function sumaVariable() {
		$total = 0;
		for ($i = 0; $i < func_num_args(); $i++) {
				$total += func_get_arg($i);
		}
		
		return $total;
}

echo sumaVariable(1, 2, 3) . "<br/>";
echo sumaVariable(5, 10, 15) . "<br/>";

function sumaVariable2(...$numeros) {
		$total = 0;
		foreach ($numeros as $numero) {
				$total += $numero;
		}
		
		return $total;
}

echo sumaVariable2(1, 2, 3, 4) . "<br/>";
echo sumaVariable2(5, 10, 15, 20, 25) . "<br/>";


function concatena2(&$cadena1, $cadena2) {
		$cadena1 .= $cadena2;
}

$saludo = "Hola";
$fin = ", mundo";

concatena2($saludo, $fin);
echo $saludo; // Muestra "Hola, mundo"
?>