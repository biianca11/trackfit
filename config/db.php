<?php
$host = "localhost";
$usuario = "root";
$password = "";
$base_de_datos = "trackfit";

$conexion = mysqli_connect($host, $usuario, $password, $base_de_datos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>