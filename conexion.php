<?php
$host = "127.0.0.1";
$usuario = "root";
$password = "";
$base_datos = "gestion_datos";
$puerto = 3307;

$conexion = mysqli_connect($host, $usuario, $password, $base_datos, $puerto);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>