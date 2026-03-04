<?php
echo "Fecha actual: ";
echo date("d-m-y") . "<br/>"; // Fecha actual: 09-02-26
echo "Fecha y hora actual: ";
echo date("d-m-Y \th:i:s") . "<br/>"; // Fecha y hora actual: 09-02-2026 01:04:49
echo "Hoy es: ";
echo date("l") . ", " . date("d") . " de " . date("F") . " de " . date("Y") . "<br/>"; // Hoy es: Monday, 09 de February de 2026

echo "Fecha actual: ";
echo date("d-m-y") . "<br/>"; // Fecha actual: 09-02-26

// Generamos una fecha nueva con mktime
$fecha = mktime(01, 28, 45, 9, 2, 2026);
$dia = date("l, d-m-y", $fecha);
$hora = date("H:i:s", $fecha);
echo "Fecha generada con mktime: $dia $hora <br/>"; // Fecha generada con mktime: Saturday, 05-10-19 10:15:35

// La fecha actual
$hoy = date_create(date("m/d/Y"));

// Otra fecha (fin de año)
$fecha = date_create("12/31/2026");
$diferencia = date_diff($hoy, $fecha);
$diasQueFaltan = $diferencia->format("%a");

echo "Faltan $diasQueFaltan días para fin de año"; // Faltan 1136 días para fin de año
?>