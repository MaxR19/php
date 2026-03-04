<?php

/*
Escribe un script que pida al usuario que ingrese un número del 1 al 12 que imprima cuántos días 
tiene ese mes (asumiendo que febrero tiene 28 días). Utiliza una estructura switch para manejar 
la evaluación de los meses.
*/

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mes = $_POST["mes"] ?? "";

    if (!is_numeric($mes)) {
        $mensaje = "<p style='color:red;'>Error: ingresa un número válido (1 al 12).</p>";
    } else {
        $mes = (int)$mes;

        switch ($mes) {
            case 1:  $dias = 31; break; // Enero
            case 2:  $dias = 28; break; // Febrero
            case 3:  $dias = 31; break; // Marzo
            case 4:  $dias = 30; break; // Abril
            case 5:  $dias = 31; break; // Mayo
            case 6:  $dias = 30; break; // Junio
            case 7:  $dias = 31; break; // Julio
            case 8:  $dias = 31; break; // Agosto
            case 9:  $dias = 30; break; // Septiembre
            case 10: $dias = 31; break; // Octubre
            case 11: $dias = 30; break; // Noviembre
            case 12: $dias = 31; break; // Diciembre
            default:
                $dias = null;
        }

        if ($dias === null) {
            $mensaje = "<p style='color:red;'>Error: el mes debe estar entre 1 y 12.</p>";
        } else {
            $mensaje = "<p>El mes <strong>$mes</strong> tiene <strong>$dias</strong> días.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Días del mes</title>
</head>
<body>
    <h2>Días que tiene un mes</h2>

    <form method="POST">
        <label>Ingresa un número de mes (1-12):</label>
        <input type="text" name="mes">
        <button type="submit">Ver días</button>
    </form>

    <?php echo $mensaje; ?>
</body>
</html>
