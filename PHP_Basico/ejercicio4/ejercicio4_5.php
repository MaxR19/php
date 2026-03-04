<?php

/*
Crea un array multidmensional que represente una tabla de multiplicar del 1 al 3. Cada fila del 
array debe contener los múltiplos de un número (1x1, 1x2, 1x3, etc). Luego, recorre el array y 
muestra los resultados en formato de tabla HTML
*/

// Array multidimensional: tabla de multiplicar del 1 al 3
$tabla = [];

for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        $tabla[$i][] = $i * $j; // añadimos el resultado a la fila del número $i
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de multiplicar (1 al 3)</title>
</head>
<body>
    <h2>Tabla de multiplicar del 1 al 3</h2>

    <table border="1" cellpadding="8">
        <?php foreach ($tabla as $fila): ?>
            <tr>
                <?php foreach ($fila as $valor): ?>
                    <td><?php echo $valor; ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
