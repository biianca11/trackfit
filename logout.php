<?php
session_start(); // Iniciamos la sesión

// Borramos todos los datos de la sesión
session_destroy();
// Borramos también la cookie de "recordarme" si existe
if (isset($_COOKIE['recordar_usuario'])) {
    setcookie('recordar_usuario', '', time() - 3600);
}

// Mandamos al usuario al login
header("Location: index.php");
exit();
?>