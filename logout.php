<?php
session_start(); // Iniciamos la sesión

// Borramos todos los datos de la sesión
session_destroy();

// Mandamos al usuario al login
header("Location: index.php");
exit();
?>