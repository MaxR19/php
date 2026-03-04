<?php

$carpeta = "C:/Users/gomez/php/Acceso_Datos_PHP";
$manejador = opendir($carpeta);
if ($manejador) {
    $fichero = readdir($manejador);
    while ($fichero !== false) {
        $rutaCompleta = $carpeta . "/" . $fichero;
        if (is_file($rutaCompleta)) {
            echo $fichero . "<br/>";
        }
        $fichero = readdir($manejador);
    }
    closedir($manejador);
}
