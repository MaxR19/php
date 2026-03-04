<?php

/*
Escribe un script que pida al usuario un número del 1 al 10 y genere la tabla de multiplicar de 
ese número utilizando un bucle for. Imprime los resultados en un formato legible, por ejemplo: 
"5 x 1 = 5"
*/

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $num = $_POST["num"] ?? "";

    if (!is_numeric($num)) {
        $mensaje = "<p style='color:red;'>Error: ingresa un número válido.</p>";
    } else {
        $num = (int)$num;

        if ($num < 1 || $num > 10) {
            $mensaje = "<p style='color:red;'>Error: el número debe estar entre 1 y 10.</p>";
        } else {
            $mensaje = "<h3>Tabla del $num</h3>";

            for ($i = 1; $i <= 10; $i++) {
                $resultado = $num * $i;
                $mensaje .= "<p>$num x $i = $resultado</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de multiplicar</title>
</head>
<body>
    <h2>Generar tabla de multiplicar (1 al 10)</h2>

    <form method="POST">
        <label>Ingresa un número del 1 al 10:</label>
        <input type="text" name="num">
        <button type="submit">Generar</button>
    </form>

    <?php echo $mensaje; ?>
</body>
</html>
