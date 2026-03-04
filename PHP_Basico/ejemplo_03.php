<?php
// variable
$radio = 3;
// constante
define("PI", 3.14159);

echo "La longitud de la circunferencia con radio $radio es " . (2 * PI * $radio)."<br/>";

// variables con el saludo en diferentes idiomas
$saludo_en = "Hello";
$saludo_es = "Hola";
$saludo_it = "Ciao";

// 1) El usuario elige el idioma por GET (ej: ?idioma=es)
// Si no viene, por defecto "en"
$idioma = $_GET["idioma"] ?? "en";

// 2) Lista de idiomas permitidos (para evitar valores raros)
$permitidos = ["en", "es", "it"];
if (!in_array($idioma, $permitidos, true)) {
  $idioma = "en";
}

// variable con nombre generado dinámicamente
$bienvenida = "saludo_" . $idioma;

// mostrar solo si el usuario envió el formulario
$mostrar = isset($_GET["idioma"]);
$texto = $mostrar ? $$bienvenida : "";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Saludo por idioma</title>
</head>
<body>
    <form method="get" action="">
        <label for="idioma">Elige un idioma:</label>
        <select name="idioma" id="idioma">
            <option value="en" <?= $idioma === "en" ? "selected" : "" ?>>Inglés</option>
            <option value="es" <?= $idioma === "es" ? "selected" : "" ?>>Español</option>
            <option value="it" <?= $idioma === "it" ? "selected" : "" ?>>Italiano</option>
        </select>
        <button type="submit">Mostrar saludo</button>
    </form>

    <!-- Sirve para mostrar en la página el saludo (el contenido del texto) en negrita, escapándolo para que sea seguro, y añade un ! al final. -->
  <?php if ($mostrar): ?>
    <p><strong><?= htmlspecialchars($texto, ENT_QUOTES, "UTF-8") ?>!</strong></p>
  <?php endif; ?>  
</body>
</html>