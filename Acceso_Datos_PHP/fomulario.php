<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Formulario de intereses</title>
</head>
<body>

  <h3>Selecciona tus intereses</h3>

  <form action="procesar.php" method="post">
    <label>Mis intereses:</label><br/>

    <select name="interes[]" size="4" multiple>
      <option value="Deportes">Deportes</option>
      <option value="Música">Música</option>
      <option value="Libros">Libros</option>
      <option value="Cine">Cine</option>
    </select>

    <br/><br/>
    <button type="submit">Enviar</button>
  </form>

</body>
</html>
