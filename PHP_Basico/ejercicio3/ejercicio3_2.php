<?php

/*
Crea un script que pida al usuario que ingrese su edad y que imprima un mensaje indicando si es un niño (0 - 12 años), 
un adolescente (13-19 años), un adulto (20-64 años) o un anciano (65 años o más). Utiliza una estructura condicional 
if...elseif...else
*/

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $edad = $_POST["edad"] ?? "";

    if (!is_numeric($edad)) {
        $mensaje = "<p style='color:red;'>Error: ingresa una edad válida.</p>";
    } else {
        $edad = (int)$edad;

        if ($edad < 0) {
            $mensaje = "<p style='color:red;'>Error: la edad no puede ser negativa.</p>";
        } elseif ($edad <= 12) {
            $mensaje = "<p>Tienes <strong>$edad</strong> años: eres un <strong>niño</strong>.</p>";
        } elseif ($edad <= 19) {
            $mensaje = "<p>Tienes <strong>$edad</strong> años: eres un <strong>adolescente</strong>.</p>";
        } elseif ($edad <= 64) {
            $mensaje = "<p>Tienes <strong>$edad</strong> años: eres un <strong>adulto</strong>.</p>";
        } else {
            $mensaje = "<p>Tienes <strong>$edad</strong> años: eres un <strong>anciano</strong>.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clasificar edad</title>
</head>
<body>
    <h2>Clasificación por edad</h2>

    <form method="POST">
        <label>Ingresa tu edad:</label>
        <input type="text" name="edad">
        <button type="submit">Enviar</button>
    </form>

    <?php echo $mensaje; ?>
</body>
</html>
