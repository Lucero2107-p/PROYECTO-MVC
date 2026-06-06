<?php

class DataBase {
    private $host = "Localhost";
    private $user = "root";
    private $pass = "";
    private $db = "colegio";

    public function conectar() {

       $conexion = new mysqli (
        $this->host,
        $this->user,
        $this->pass,
        $this->db
       );

       if ($conexion->connect_error) {
        die("Error de conexión");
       }

       return $conexion;
    }
}J