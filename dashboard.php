<?php
session_start(); // Iniciamos la sesión

// Si el usuario NO está logueado, lo mandamos al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

include 'config/db.php'; // Conectamos a la base de datos

// Cogemos el id del usuario de la sesión
$usuario_id = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['usuario_nombre'];

// Buscamos todas las sesiones de este usuario
$consulta = "SELECT * FROM sesiones WHERE usuario_id = '$usuario_id' ORDER BY fecha DESC";
$resultado = mysqli_query($conexion, $consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackFit - Mis entrenamientos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-dashboard">
    <!-- Barra de navegación -->
    <nav>
        <div class="nav-logo">
            <img src="img/logo.png" alt="logo" class="logo-nav">
            <span>TrackFit</span>
        </div>
        <div class="nav-derecha">
            <span>Hola, <?php echo $usuario_nombre; ?> 👋</span>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="contenido">
        <div class="cabecera">
            <h2>Mis entrenamientos</h2>
            <a href="sesiones/crear.php" class="btn-verde">+ Nueva sesión</a>
        </div>

        <!-- Lista de sesiones -->
        <div class="lista-sesiones">
            <?php if (mysqli_num_rows($resultado) == 0): ?>
                <p class="sin-sesiones">Todavía no tienes entrenamientos. ¡Crea tu primera sesión!</p>
            <?php else: ?>
                <?php while ($sesion = mysqli_fetch_assoc($resultado)): ?>
                    <div class="tarjeta-sesion">
                        <div class="tarjeta-info">
                            <h3><?php echo $sesion['fecha']; ?></h3>
                            <p><?php echo $sesion['descripcion']; ?></p>
                        </div>
                        <a href="sesiones/ver.php?id=<?php echo $sesion['id']; ?>" class="btn-ver">Ver →</a>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>