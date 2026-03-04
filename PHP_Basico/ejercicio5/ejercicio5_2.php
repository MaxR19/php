<?php

/*
Crea una función llamada calculadora() que reciba tres parámetros: dos números y 
una operacion (suma, resta, multiplicación o división). La función debe realizar 
la operación indicada y devolver el resultado.
*/

function calculadora(float $num1, float $num2, string $operacion): float|string {
    $operacion = strtolower(trim($operacion));

    switch ($operacion) {
        case "suma":
            return $num1 + $num2;

        case "resta":
            return $num1 - $num2;

        case "multiplicación":
        case "multiplicacion":
            return $num1 * $num2;

        case "división":
        case "division":
            if ($num2 == 0.0) {
                return "Error: no se puede dividir entre 0.";
            }
            return $num1 / $num2;

        default:
            return "Error: operación no válida.";
    }
}

// Prueba
echo calculadora(10.5, 2, "division");
?>
