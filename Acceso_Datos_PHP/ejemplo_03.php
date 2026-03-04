<?php
$archivo = "ejemplo.txt";

// 1) Si el usuario envía el formulario, guardamos lo escrito
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $texto = trim($_POST["texto"] ?? "");

    if ($texto !== "") {
        // Abrimos en modo "a" (append) para añadir al final
        $f = fopen($archivo, "a");

        // Escribimos la línea y un salto de línea
        fwrite($f, $texto . PHP_EOL);

        // Cerramos el archivo (muy importante)
        fclose($f);
    }
}

// 2) Si el archivo no existe todavía, lo creamos vacío
if (!file_exists($archivo)) {
    $f = fopen($archivo, "w"); // crea el archivo vacío
    fclose($f);
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ejemplo ficheros</title>
</head>
<body>

<h3>Escribir en el fichero</h3>
<form method="post" action="">
  <input type="text" name="texto" placeholder="Escribe una línea" />
  <button type="submit">Guardar</button>
</form>

<hr>

<h4>Fichero leído con readfile():</h4>
<?php
// readfile() imprime directamente el contenido
readfile($archivo);
?>

<hr>

<h4>Fichero leído con file_get_contents():</h4>
<?php
// file_get_contents() devuelve un string con todo el contenido
$cadena = file_get_contents($archivo);
echo nl2br(htmlspecialchars($cadena, ENT_QUOTES, "UTF-8"));
?>

<hr>

<h4>Fichero leído con file():</h4>
<?php
// file() devuelve un array donde cada elemento es una línea
$lineas = file($archivo, FILE_IGNORE_NEW_LINES);

foreach ($lineas as $num => $linea) {
    echo "Línea " . ($num + 1) . ": " . htmlspecialchars($linea, ENT_QUOTES, "UTF-8") . "<br>";
}
?>

</body>
</html>
