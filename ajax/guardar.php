<?php

require_once "../config/Database.php";
require_once "../controllers/Alumnocontroller.php";

$db = new Database();
$con = $db->conectar();

$controller = 
new AlumnoController($con);

$controller->guardar(
    $POST['nombre'],
    $POST['carrera']
);

echo "ok";