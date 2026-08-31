<?php

require_once "../config/database.php";
require_once "../apps/models/persona.php";

$database = new database();
$conexion = $database->conectar();

if ($conexion) {
    echo "conexion exitosa";
} else {
    echo "no sirve";
}

$mostrar = new personaM();
$mostrar1 = $mostrar->listar();

print_r($mostrar1);