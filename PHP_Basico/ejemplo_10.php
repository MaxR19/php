<?php
$cadena = "Esto es una cadena";
echo "<strong>Cadena original:</strong> $cadena <br/>";
$array = explode(" ", $cadena);
echo "<strong>Conversión a array: </strong>";
print_r($array);
echo "<strong>Conversión a cadena con guiones: </strong>";
$cadena2 = implode("-", $array);
echo $cadena2;

$matriz = array(array(1, 2, 3), array(4, 5, 6), array(7, 8, 9));

$matriz = array(array(1, 2, 3), array(4, 5, 6), array(7, 8, 9));
$numfila = 1;
foreach ($matriz as $fila) {    
		echo "<strong>Fila $numfila: </strong>";    
		foreach ($fila as $valor) {        
				echo $valor . " ";    
		}    
		
		$numfila++;    
		echo "<br/>";               
}

$contactos = array( "Juan" => array("Tfno" => "111111", "Email" => "juan@gmail.com"),    
		"Maria" => array("Tfno" => "2222222", "Email" => "maria@gmail.com"),    
		"Elena" => array("Tfno" => "33333", "Email" => "elena@hotmail.com")     
);

foreach ($contactos as $clave => $contacto) {    
		echo "<strong>Nombre contacto: $clave: </strong><br/>";    
		foreach ($contacto as $clave2 => $valor) {        
				echo "<strong>$clave2: </strong>$valor<br/>";    
		}           
}
?>