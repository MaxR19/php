<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $n = $_POST["n"] ?? "";

    if (!is_numeric($n)) {
        $mensaje = "<p style='color:red;'>Error: ingresa un número válido.</p>";
    } else {
        $n = (int)$n;

        // Si el número es menor que 1, detenemos el proceso
        if ($n < 1) {
            $mensaje = "<p style='color:red;'>Error: el número debe ser mayor o igual a 1.</p>";
        } else {
            $suma = 0;
            $i = 1;

            // Bucle while para sumar desde 1 hasta n
            while ($i <= $n) {
                $suma += $i;
                $i++;
            }

            $mensaje = "<p>La suma de 1 hasta <strong>$n</strong> es: <strong>$suma</strong></p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Suma con while</title>
</head>
<body>
    <h2>Sumar números desde 1 hasta N</h2>

    <form method="POST">
        <label>Ingresa un número (>= 1):</label>
        <input type="text" name="n">
        <button type="submit">Calcular</button>
    </form>

    <?php echo $mensaje; ?>
</body>
</html>
