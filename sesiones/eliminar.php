<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$sesion_id = $_GET['id'];

// Borramos la sesión solo si es del usuario que ha iniciado sesión
$consulta = "DELETE FROM sesiones WHERE id = '$sesion_id' AND usuario_id = '$usuario_id'";
mysqli_query($conexion, $consulta);

header("Location: ../dashboard.php");
exit();
?>

<!--Este archivo no muestra nada en pantalla, solo borra y redirige.
 Cuando borramos la sesión, gracias al ON DELETE CASCADE que pusimos en la base de datos 
 al principio, se borran automáticamente sus ejercicios y series también. !-->