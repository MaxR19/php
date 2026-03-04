<?php
require_once "funciones.php";

$mensaje = "";

// Procesar acciones
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "agregar") {
        $descripcion = $_POST["descripcion"] ?? "";
        $estado = $_POST["estado"] ?? "pendiente";

        if (!in_array($estado, estadosValidos(), true)) $estado = "pendiente";

        $ok = agregarTarea($descripcion, $estado);
        $mensaje = $ok ? "✅ Tarea agregada." : "❌ Error: descripción vacía.";
    }

    if ($accion === "eliminar") {
        $id = $_POST["id"] ?? "";
        $ok = ($id !== "") ? eliminarTarea($id) : false;
        $mensaje = $ok ? "🗑️ Tarea eliminada." : "❌ No se pudo eliminar.";
    }

    if ($accion === "estado") {
        $id = $_POST["id"] ?? "";
        $estado = $_POST["estado"] ?? "";

        if (!in_array($estado, estadosValidos(), true)) $estado = "pendiente";

        $ok = ($id !== "") ? actualizarEstado($id, $estado) : false;
        $mensaje = $ok ? "🔁 Estado actualizado." : "❌ No se pudo actualizar.";
    }
}

$tareas = leerTareas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .box { border: 1px solid #ccc; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        th { background: #f2f2f2; }
        .msg { padding: 10px; background: #eef; border: 1px solid #99f; border-radius: 6px; margin-bottom: 15px; }
        .acciones form { display: inline-block; margin-right: 8px; }
        select, input[type="text"] { padding: 6px; }
        button { padding: 6px 10px; cursor: pointer; }
    </style>
</head>
<body>

<h1>Sistema de Gestión de Tareas</h1>
<p>Agrega, lista, elimina y cambia el estado de tareas guardadas en un archivo de texto.</p>

<?php if ($mensaje !== ""): ?>
    <div class="msg"><?php echo htmlspecialchars($mensaje); ?></div>
<?php endif; ?>

<div class="box">
    <h2>Agregar nueva tarea</h2>
    <form method="POST">
        <input type="hidden" name="accion" value="agregar">

        <label>Descripción:</label><br>
        <input type="text" name="descripcion" style="width: 100%;" placeholder="Escribe la tarea..."><br><br>

        <label>Estado:</label>
        <select name="estado">
            <option value="pendiente">Pendiente</option>
            <option value="en_progreso">En progreso</option>
            <option value="completada">Completada</option>
        </select>

        <button type="submit">Agregar</button>
    </form>
</div>

<div class="box">
    <h2>Lista de tareas</h2>

    <?php if (count($tareas) === 0): ?>
        <p>No hay tareas todavía.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tareas as $t): ?>
                <tr>
                    <td><?php echo htmlspecialchars($t["descripcion"]); ?></td>
                    <td><?php echo htmlspecialchars(nombreEstadoBonito($t["estado"])); ?></td>
                    <td class="acciones">
                        <!-- Cambiar estado -->
                        <form method="POST">
                            <input type="hidden" name="accion" value="estado">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($t["id"]); ?>">
                            <select name="estado">
                                <option value="pendiente"   <?php if ($t["estado"] === "pendiente") echo "selected"; ?>>Pendiente</option>
                                <option value="en_progreso" <?php if ($t["estado"] === "en_progreso") echo "selected"; ?>>En progreso</option>
                                <option value="completada"  <?php if ($t["estado"] === "completada") echo "selected"; ?>>Completada</option>
                            </select>
                            <button type="submit">Actualizar</button>
                        </form>

                        <!-- Eliminar -->
                        <form method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($t["id"]); ?>">
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
