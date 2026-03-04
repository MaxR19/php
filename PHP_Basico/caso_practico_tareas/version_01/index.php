<?php

include 'funciones.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
		if (isset($_POST['agregar'])) {
				$descripcion = $_POST['descripcion'];
				$estado = $_POST['estado'];
				agregarTarea($descripcion, $estado); 
		} 
		elseif (isset($_POST['eliminar'])) {
				$id = $_POST['id'];
				eliminarTarea($id); 
		} 
		elseif (isset($_POST['modificar'])) {
				$id = $_POST['id'];
				$nuevoEstado = $_POST['nuevoEstado'];
				modificarEstadoTarea($id, $nuevoEstado); 
		}
}
?>

<!DOCTYPE html>
<html lang="es">
		<head> <meta charset="UTF-8"> 
		<title>Gestión de Tareas</title>
		</head>
		
		<body> 
				<h1>Gestión de Tareas</h1> 
				<form method="POST">
					<input type="text" name="descripcion" placeholder="Descripción de la tarea" required>
					<select name="estado">
						<option value="pendiente">Pendiente</option>
						<option value="en progreso">En Progreso</option>
						<option value="completada">Completada</option>
					</select>
					<button type="submit" name="agregar">Agregar Tarea</button> 
				</form>
				
				<h2>Lista de Tareas</h2> 
				<ul>
						<?php
						$tareas = listarTareas();
						foreach ($tareas as $id => $tarea) {
						echo "<li>{$tarea[0]} - Estado: {$tarea[1]} 
						<form method='POST' style='display:inline;'>
						<input type='hidden' name='id' value='{$id}'>
						<button type='submit' name='eliminar'>Eliminar</button>
						</form> 
						<form method='POST' style='display:inline;'>
						<input type='hidden' name='id' value='{$id}'>
						<select name='nuevoEstado'>
						<option value='pendiente'>Pendiente</option>
						<option value='en progreso'>En Progreso</option>
						<option value='completada'>Completada</option>
						</select>  
						<button type='submit' name='modificar'>Modificar Estado</button> 
						</form> </li>";}?> 
				</ul>
		</body>
</html>