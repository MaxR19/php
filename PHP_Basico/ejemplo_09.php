<?php
$telefonos = array("Juan" => "66611223", "Maria" => "65432101");
echo $telefonos["Juan"];
$telefonos["nombre"] = "telefono"; 
// crea la posición "nombre" con el contenido "telefono"
$telefonos[] = "nuevo_telefono"; // se asignará a la clave 0
foreach ($array as $clave => $valor) {    
	// para cada $clave => $valor del $array    
	echo "<strong>Nombre</strong>: $clave <strong>Teléfono</strong>: $valor<br/>";
}
$telefonos2 = array("Juan" => "66611223", "Maria" => "65432101");
$telefonos2["Susana"] = "6111111";
$telefonos2[] = "123123123";

foreach ($telefonos2 as $clave => $valor) {    
		echo "<strong>Nombre</strong>: $clave <strong>Teléfono</strong>: $valor<br/>";       
}
?>