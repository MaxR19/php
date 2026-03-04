<?php

$fichero = "ejemplo.txt";
if (file_exists($fichero)) {

    echo "<h4>Línea a línea</h4>";
    $f = fopen($fichero, "r");
    $linea = fgets($f);
    while (!feof($f)) {
        echo nl2br($linea);
        $linea = fgets($f);
    }
    fclose($f);

    echo "<h4>Carácter a carácter</h4>";
    $f = fopen($fichero, "r");
    $caracter = fgetc($f);
    while (!feof($f)) {
        echo "$caracter<br/>";
        $caracter = fgetc($f);
    }
    fclose($f);
}
