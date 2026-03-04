<?php

const ARCHIVO_TAREAS = __DIR__ . "/tareas.txt";

function leerTareas(): array {
    if (!file_exists(ARCHIVO_TAREAS)) {
        return [];
    }

    $lineas = file(ARCHIVO_TAREAS, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $tareas = [];

    foreach ($lineas as $linea) {
        $tarea = json_decode($linea, true);
        if (is_array($tarea) && isset($tarea["id"], $tarea["descripcion"], $tarea["estado"])) {
            $tareas[] = $tarea;
        }
    }

    return $tareas;
}

function guardarTareas(array $tareas): bool {
    $contenido = "";
    foreach ($tareas as $tarea) {
        $contenido .= json_encode($tarea, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    }
    return file_put_contents(ARCHIVO_TAREAS, $contenido) !== false;
}

function agregarTarea(string $descripcion, string $estado): bool {
    $descripcion = trim($descripcion);
    $estado = trim($estado);

    if ($descripcion === "") return false;

    $tareas = leerTareas();

    $nueva = [
        "id" => uniqid(), // id único
        "descripcion" => $descripcion,
        "estado" => $estado
    ];

    $tareas[] = $nueva;
    return guardarTareas($tareas);
}

function eliminarTarea(string $id): bool {
    $tareas = leerTareas();
    $tareasFiltradas = array_filter($tareas, fn($t) => $t["id"] !== $id);
    return guardarTareas(array_values($tareasFiltradas));
}

function actualizarEstado(string $id, string $nuevoEstado): bool {
    $tareas = leerTareas();
    $cambiado = false;

    foreach ($tareas as &$tarea) {
        if ($tarea["id"] === $id) {
            $tarea["estado"] = $nuevoEstado;
            $cambiado = true;
            break;
        }
    }

    return $cambiado ? guardarTareas($tareas) : false;
}

function estadosValidos(): array {
    return ["pendiente", "en_progreso", "completada"];
}

function nombreEstadoBonito(string $estado): string {
    return match ($estado) {
        "pendiente" => "Pendiente",
        "en_progreso" => "En progreso",
        "completada" => "Completada",
        default => $estado
    };
}
