<?php

require_once__DIR__ . '/../models/AlumnoModel.php';

class AlumnoController {
    private $modelo; 

    public function __construct($conexion) {
        $this->modelo =
        new AlumnoModel($conexion);
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function guardar($nombre,$carrera) {
        return $this->modelo->guardar(
            $nombre,
            $carrera
        );
    }

    public function eliminar($id) {
        return $this->modelo->eliminar($id);''
    }
}