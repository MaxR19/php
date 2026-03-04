<?php
// Usando while
$contador = 1;
while ($contador <= 10) {    
		echo "$contador<br/>";    
		$contador++;
}

// Usando do...while
$contador = 1;
do {    
		echo "$contador<br/>";    
		$contador++;
} while ($contador <= 10);

// Usando for
for ($contador = 1; $contador <= 10; $contador++) {    
		echo "$contador<br/>";
}

// Usando foreach
$colores = ["rojo", "verde", "azul", "amarillo"];
foreach ($colores as $color) {    
	echo "$color<br/>";
}

foreach ($colores as $clave => $color) {   
	echo "El color en la posición $clave es $color<br/>";
}
?>