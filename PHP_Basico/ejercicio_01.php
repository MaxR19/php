<?php

/*
Ejercicio 1: Crear un archivo PHP que muestre un saludo personalizado.
Define una variable con tu nombre e imprime un mensaje
de bienvenida que incluya tu nombre.

Requisitos del ejercicio:
- Necesitaremos un formulario HTML para que el usuario pueda ingresar su nombre.
- El formulario debe enviar el nombre al mismo archivo PHP utilizando el método GET.
- El archivo PHP debe recoger el nombre enviado por el formulario y mostrar un mensaje de bienvenida personalizado.
*/

// Recogemos el nombre del usuario con el GET del formulario, y si no viene, por defecto una cadena vacía
$nombre = trim($_GET["nombre"] ?? "");

// Función para construir el saludo (el escape se hace al imprimir, para evitar problemas de seguridad)
function saludar($nombre) {
    return "Buenos días, ". $nombre;
}
?>
<!-- Este formulario permite al usuario escribir su nombre y enviarlo para mostrar el saludo personalizado. -->
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Saludo</title>
</head>
<body>
    <form method="get" action="">
        <div>
            <label for="nombre">Escribe tu nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Escribe tu nombre"  value="<?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?>">
            <button type="submit">Enviar</button>
        </div>
    </form>
      <?php if ($nombre !== ""): ?>
    <p><strong><?= htmlspecialchars(saludar($nombre), ENT_QUOTES, "UTF-8") ?>!</strong></p>
  <?php endif; ?>   
</body>
</html>

<?php
/*

1. El atributo value="<?=...?>" sirve para rellenar el campo con el valor que ya tiene $nombre (el que vino recogido por GET).
Ejemplo:
La primera vez que cargas la página normalmente no hay GET, así que $nombre queda como cadena vacía.
Escribes Ana y pulsas Enviar → la URL añade al final el parámetro como par clave-valor: ?nombre=Ana.
PHP recibe $_GET["nombre"] donde $_GET["nombre"] = "Ana". Por eso, al final $nombre = "Ana".
Al volver a dibujar el HTML, el input sale así:
<input ... value="Ana">
Además usamos htmlspecialchars(...) por seguridad, para que si alguien escribe caracteres raros (como < " etc.) no rompa el HTML ni se pueda inyectar código.

2. Sirve para que el saludo solo aparezca cuando el usuario haya escrito un nombre.
Significa: “si $nombre NO está vacío” (es decir, tiene algo escrito):
    Si se cumple la condición, llama a la función saludar para imprimir Buenos días, Nombre.
*/
?>