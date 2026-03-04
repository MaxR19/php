<?php

/*
Escribe un script que calcule la diferencia en días entre la fecha actual 
y el 31 de diciembre del año en curso. Utiliza la clase DateTime y muestra 
el resultado en un mensaje que diga "Faltan X días para fin de año"
*/

// Fecha actual
$hoy = new DateTime();

// 31 de diciembre del año en curso
$finDeAno = new DateTime(date("Y") . "-12-31");

// Diferencia entre fechas
$diferencia = $hoy->diff($finDeAno);

// Días totales de diferencia
$dias = $diferencia->days;

// Mostramos el resultado
echo "Faltan $dias días para fin de año";
?>
