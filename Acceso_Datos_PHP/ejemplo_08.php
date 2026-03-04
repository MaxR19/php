<?php
$fichero = "curso.json";
if (file_exists($fichero)) {
    $json = file_get_contents($fichero);
    $datos = json_decode($json, true);
    foreach ($datos["DAW"] as $modulo) {
        foreach ($modulo as $clave => $valor) {
            echo "$clave: $valor <br/>";
        }
        echo "<br/>";
    }
} else {
    echo "El fichero no existe";
}
?>

