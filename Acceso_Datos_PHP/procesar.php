<?php
// Si no vienen intereses, ponemos un array vacío
$intereses = $_POST["interes"] ?? [];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Resultado</title>
</head>
<body>

  <h3>Intereses recibidos</h3>

  <?php if (empty($intereses)): ?>
    <p>No seleccionaste ningún interés.</p>
  <?php else: ?>
    <p>Has seleccionado:</p>
    <ul>
      <?php foreach ($intereses as $i): ?>
        <li><?= htmlspecialchars($i, ENT_QUOTES, "UTF-8") ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <a href="formulario.php">Volver</a>

</body>
</html>
