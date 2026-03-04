<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recogemos la cadena y eliminamos espacios al inicio y al final
    $cadena = trim($_POST["cadena"] ?? "");

    // Verificamos si está vacía
    if ($cadena === "") {
        $mensaje = "<p style='color:red;'>Error: la cadena está vacía.</p>";
    } else {
        $mensaje = "<p>Cadena ingresada: <strong>" . htmlspecialchars($cadena) . "</strong></p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Trim y comprobar vacío</title>
</head>
<body>
    <h2>Ingresar una cadena</h2>

    <form method="POST">
        <label>Escribe una cadena:</label>
        <input type="text" name="cadena">
        <button type="submit">Enviar</button>
    </form>

    <?php echo $mensaje; ?>
</body>
</html>
