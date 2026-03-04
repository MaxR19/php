<?php

$carpeta = "C:/Users/gomez/php/Acceso_Datos_PHP";
$lista = scandir($carpeta);
echo "Ficheros encontrados: " . count($lista) . "<br/>";
echo $lista[0] . "<br/>";
echo $lista[1] . "<br/>";

foreach ($lista as $fichero) {
    $rutaCompleta = $carpeta . "/" . $fichero;
    if (is_file($rutaCompleta)) {
        echo $fichero . "<br/>";
    }
}
