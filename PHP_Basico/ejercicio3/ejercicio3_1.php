<?php

/*
Escribe un script que solicite al usuario que ingrese un número y determine 
si el número es par o impar. Utiliza una estructura condicional if para 
realizar esta evaluación.
*/

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $numero = $_POST["numero"] ?? "";

    if (!is_numeric($numero)) {
        $resultado = "<p style='color:red;'>Error: escribe un número válido.</p>";
    } else {
        if ($numero % 2 == 0) {
            $resultado = "<p>El número <strong>$numero</strong> es <strong>par</strong>.</p>";
        } else {
            $resultado = "<p>El número <strong>$numero</strong> es <strong>impar</strong>.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Par o impar</title>
</head>
<body>
    <h2>Comprobar si un número es par o impar</h2>

    <form method="POST">
        <label>Ingresa un número:</label>
        <input type="text" name="numero">
        <button type="submit">Comprobar</button>
    </form>

    <?php echo $resultado; ?>
</body>
</html>
