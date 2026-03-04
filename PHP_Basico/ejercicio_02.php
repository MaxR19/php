<?php

/*
Ejercicio 2. Crea un archivo PHP que realice operaciones aritméticas. Declara dos variables
númericas y realiza las operaciones de suma, resta, multiplicación y división, imprimiendo 
los resultados en la página.

Requisitos del ejercicio:
- Necesitamos declarar dos variables numéricas, por ejemplo $num1 y $num2.
- Realizar las operaciones de suma, resta, multiplicación y división utilizando estas variables.
- Imprimir los resultados de cada operación en la página de forma clara y legible.
- Para hacerlo más interactivo, podemos permitir que el usuario ingrese los números y la operación
*/

// 1) Declarar las variables y recoger los datos introducidos por el usuario por GET (con valores por defecto)
$num1 = $_GET["num1"] ?? "";
$num2 = $_GET["num2"] ?? "";
$operacion = $_GET["operacion"] ?? "";
$error = "";
$resultado = null;
$opsPermitidas = ["+", "-", "*", "/"];

// 2) Saber si el usuario envió el formulario
$mostrar = trim($num1) !== "" && trim($num2) !== "" && trim($operacion) !== "";

// 3) Validar números: enteros y rango 0-100
if ($mostrar) {
  // 1) Validar números: enteros y rango 0-100
  if (filter_var($num1, FILTER_VALIDATE_INT) === false || $num1 < 0 || $num1 > 100) {
    $error = "El primer número no es válido (0 a 100).";
  } 
  elseif (filter_var($num2, FILTER_VALIDATE_INT) === false || $num2 < 0 || $num2 > 100) {
    $error = "El segundo número no es válido (0 a 100).";
  }
  // 2) Validar operación
  elseif (!in_array($operacion, $opsPermitidas, true)) {
    $error = "Operación no válida.";
  }
  // 3) División entre 0
  elseif ($operacion === "/" && (int)$num2 === 0) {
    $error = "No se puede dividir entre 0.";
  }
  // 4) Calcular
  else {
    $a = (int)$num1;
    $b = (int)$num2;

    switch ($operacion) {
      case "+": $resultado = $a + $b; break;
      case "-": $resultado = $a - $b; break;
      case "*": $resultado = $a * $b; break;
      case "/": $resultado = $a / $b; break;
    }
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Calculadora</title>
</head>
<body>
    <form method="get" action="">
        <div>
            <label for="num1">Elige el 1º número:</label>
            <select name="num1" id="num1">
                <option value="">-- Selecciona --</option>
                <?php for ($i = 0; $i <= 100; $i++): ?>
                    <option value="<?= $i ?>" <?= (string)$num1 === (string)$i ? "selected" : "" ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <label for="operacion">Elige la operación aritmética:</label>
            <select name="operacion" id="operacion">
                <option value="" <?= $operacion=== "" ? "selected" : "" ?>>-- Selecciona --</option>
                <option value="+" <?= $operacion=== "+" ? "selected" : "" ?>>+</option>
                <option value="-" <?= $operacion=== "-" ? "selected" : "" ?>>-</option>
                <option value="*" <?= $operacion=== "*" ? "selected" : "" ?>>*</option>
                <option value="/" <?= $operacion=== "/" ? "selected" : "" ?>>/</option>
            </select>
        </div>
        <div>
            <label for="num2">Elige el 2º número:</label>
            <select name="num2" id="num2">
                <option value="">-- Selecciona --</option>
                <?php for ($i = 0; $i <= 100; $i++): ?>
                    <option value="<?= $i ?>" <?= (string)$num2 === (string)$i ? "selected" : "" ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <button type="submit">Mostrar resultado</button>
    </form>

    <!-- Sirve para mostrar en la página el saludo (el contenido del texto) en negrita, escapándolo para que sea seguro, y añade un ! al final. -->
    <?php if ($mostrar): ?>
        <?php if ($error !== ""): ?>
            <p><strong><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></strong></p>
        <?php else: ?>
            <p><strong>Resultado: <?= htmlspecialchars((string)$resultado, ENT_QUOTES, "UTF-8") ?></strong></p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>