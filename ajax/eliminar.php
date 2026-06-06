<?php

require_once "../config/Database.php";
require_once "../controllers/AlumnoController.php";

$db = new Database();
$con = $db->conector();

$controller = 
new AlumnoController($con);

$controller->eliminar(
    $_POST['id']
);

echo "ok";