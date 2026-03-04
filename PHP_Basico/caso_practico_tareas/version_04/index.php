<?php
require_once 'funciones.php';
// Se inicializan las variables de filtro
$filtarea = '';
$filestado = '';
// Se inicializa la variable que contendrá el array de tareas
$tareas = [];
// Verificamos si se ha enviado el formulario de filtro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filtarea = $_POST['tarea'] ?? '';
    $filestado = $_POST['estado'] ?? '';
}
// Obtenemos el listado de tareas aplicando los filtros
$tareas = listarTareas($filtarea, $filestado);
?> 
<html> 
<head> 
    <title>Gestion de Tareas</title> 
    <script src="funciones.js"></script> 
    <link rel="stylesheet" href="estilos.css"> 
</head> 
<body> 
    <form id="frm" name="frm" action="funciones.php" method="post"> 
        <input type="hidden" id="tarea" name="tarea"> 
        <input type="hidden" id="estado" name="estado"> 
        <input type="hidden" id="id" name="id"> 
        <div id="principal"> 
            <div id="filtro"> 
                <div> 
                    <input type="text" 
                        value="<?= htmlspecialchars($filtarea, ENT_QUOTES, 'UTF-8') ?>" 
                        id="filTarea" 
                        name="filTarea" 
                        onchange="filtrar()" 
                    /> 
                </div> 
                <div> 
                    <select id="filEstado" name="filEstado" onchange="filtrar()"> 
                        <option value=""> 
                        </option>
                        <option value="pendiente" <?= $filestado === 'pendiente' ? 'selected' : '' ?>>
                            pendiente 
                        </option>
                        <option value="en progreso" <?= $filestado === 'en progreso' ? 'selected' : '' ?>>
                            en progreso 
                        </option>
                        <option value="completada" <?= $filestado === 'completada' ? 'selected' : '' ?>>
                            completada 
                        </option> 
                    </select> 
                </div> 
            </div> 
            <div id="cabecera">
                <div>Tarea</div> 
                <div>Estados</div> 
                <div>Botonera</div> 
            </div> 
            <!-- Botón fuera del listado -->
            <div style="margin: 10px 0;"> 
                <input type="button" class="btn" onclick="anadirFila();" value="Crear tarea (ADD)" /> 
            </div> 
            <div id="listado"> 
                <?php if (empty($tareas)): ?> 
                    <p>No hay tareas aún.</p> 
                <?php else: ?> 
                    <?php foreach ($tareas as $tarea):?> 
                        <div> 
                            <input type="text" 
                                id="tarea<?= $tarea->getId() ?>" 
                                value="<?= htmlspecialchars($tarea->tarea, ENT_QUOTES, 'UTF-8') ?>" 
                            /> 
                        </div> 
                        <div> 
                            <select id="estado<?= $tarea->getId() ?>" name="filEstado"> 
                                <option value=""> 
                                </option>
                                <option value="pendiente" <?= $tarea->getEstado() === 'pendiente' ? 'selected' : '' ?>>
                                    pendiente
                                </option>
                                <option value="en progreso" <?= $tarea->getEstado() === 'en progreso' ? 'selected' : '' ?>>
                                    en progreso
                                </option>
                                <option value="completada" <?= $tarea->getEstado() === 'completada' ? 'selected' : '' ?>>
                                    completada 
                                </option> 
                            </select> 
                        </div> 
                        <div> 
                            <input type="button" class="btnAnadir" onclick="modificar('<?= $tarea->getId() ?>');" value="MOD" /> 
                            <input type="button" class="btnAnadir" onclick="eliminar('<?= $tarea->getId() ?>');" value="DEL" /> 
                        </div> 
                    <?php endforeach; ?> 
                <?php endif; ?> 
            </div> 
        </div> 
    </form> 
</body> 
</html>