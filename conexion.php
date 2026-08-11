<?php

$server = "localhost";
$usuario = "root";
$contra = "";
$database = "prueba";

$conexion = mysqli_connect($server, $usuario, $contra, $database);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>