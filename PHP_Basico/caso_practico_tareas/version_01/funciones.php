<?php
function agregarTarea($descripcion, $estado) {
		$tarea = "$descripcion|$estado\n";
		file_put_contents('tareas.txt', $tarea, FILE_APPEND);
}

function listarTareas() {
		$tareas = file('tareas.txt', FILE_IGNORE_NEW_LINES);
		return array_map(function($tarea) {
				return explode('|', $tarea);
		}, $tareas);
}

function eliminarTarea($id) {
		$tareas = listarTareas();
		if (isset($tareas[$id])) {
				unset($tareas[$id]);
				file_put_contents('tareas.txt', '');
				foreach ($tareas as $tarea) {
						$tareaStr = implode('|', $tarea) . "\n"; 
						file_put_contents('tareas.txt', $tareaStr, FILE_APPEND);
				}
				return true;
		}
		return false;
}

function modificarEstadoTarea($id, $nuevoEstado) {
		$tareas = listarTareas(); 
		if (isset($tareas[$id])) {
				$tareas[$id][1] = $nuevoEstado;
				file_put_contents('tareas.txt', '');
				foreach ($tareas as $tarea) {
						$tareaStr = implode('|', $tarea) . "\n";
						file_put_contents('tareas.txt', $tareaStr, FILE_APPEND);
				}
				return true;
		}
		return false;
}
?>