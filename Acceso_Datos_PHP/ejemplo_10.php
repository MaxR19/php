<?php
session_start();

// 1) Si existe cookie, usamos ese nombre como valor por defecto
$nombreCookie = $_COOKIE['nombre'] ?? '';

// 2) Contador en sesión
if (!isset($_SESSION['visitas'])) {
    $_SESSION['visitas'] = 0;
}
$_SESSION['visitas']++;

// 3) Si envía el formulario, guardamos cookie y sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');

    if ($nombre !== '') {
        // Guardar nombre en cookie (1 día)
        setcookie('nombre', $nombre, time() + 86400, '/');
        // Guardar también en sesión (opcional, para usarlo al instante)
        $_SESSION['nombre'] = $nombre;
    }

    // Redirigir para evitar reenvío del formulario
    header("Location: ejemplo_10.php");
    exit();
}

// 4) Nombre a mostrar: primero sesión, luego cookie, si no vacío
$nombreMostrar = $_SESSION['nombre'] ?? $nombreCookie;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sesión + Cookie</title>
</head>
<body>

<h3>Ejemplo: cookie (nombre) + sesión (visitas)</h3>

<form method="post">
  <label for="nombre">Tu nombre:</label>
  <input
    type="text"
    id="nombre"
    name="nombre"
    value="<?= htmlspecialchars($nombreMostrar, ENT_QUOTES, 'UTF-8') ?>"
  >
  <button type="submit">Guardar</button>
</form>

<hr>

<p>
  <strong>Nombre guardado:</strong>
  <?= $nombreMostrar !== '' ? htmlspecialchars($nombreMostrar, ENT_QUOTES, 'UTF-8') : 'No hay nombre aún' ?>
</p>

<p><strong>Visitas en esta sesión:</strong> <?= (int)$_SESSION['visitas'] ?></p>

<p>
  <a href="logout.php">Cerrar sesión (reinicia contador)</a>
</p>

</body>
</html>
