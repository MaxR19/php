<?php
class Tarea {
    public int $id;
    public string $tarea;
    public string $estado;
    public const ESTADOS_VALIDOS = ['', 'pendiente', 'en progreso', 'completada'];
    
    public function __construct($data = []) {
        if (!empty($data)) {
            $this->id = (int)($data['id'] ?? 0);
            $this->tarea = (string)($data['tarea'] ?? '');
            $this->estado = (string)($data['estado'] ?? '');
        }
    }

    public function getId() {
        return $this->id;
    }

    public function setId($nuevoId) {
        $this->id = $nuevoId;
    }

    public function getTarea() {
        return $this->tarea;
    }

    public function setTarea($nuevaTarea) {
        $this->tarea = $nuevaTarea;
    }

    public function setEstado(string $nuevoEstado) {
        $this->estado = in_array($nuevoEstado, self::ESTADOS_VALIDOS, true) ? $nuevoEstado : '';
    }
    
    public function getEstado() {
        return $this->estado;
    }

    
}
