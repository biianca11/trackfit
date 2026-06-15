<?php
session_start();

// Si no está logueado lo mandamos al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$error = "";
$exito = "";

// Cuando el usuario envía el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    // Insertamos la sesión en la base de datos
    $consulta = "INSERT INTO sesiones (usuario_id, fecha, descripcion) VALUES ('$usuario_id', '$fecha', '$descripcion')";
    $resultado = mysqli_query($conexion, $consulta);

    if ($resultado) {
        // Si se ha creado bien, volvemos al dashboard
        header("Location: ../dashboard.php");
        exit();
    } else {
        $error = "Ha habido un error, inténtalo de nuevo";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackFit - Nueva sesión</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="body-dashboard">

    <!-- Barra de navegación -->
    <nav>
        <div class="nav-logo">
            <img src="../img/logo.png" alt="logo" class="logo-nav">
            <span>TrackFit</span>
        </div>
        <div class="nav-usuario">
            <img src="../img/usuario.png" alt="usuario" class="icono-usuario">
            <div class="menu-usuario">
                <p class="menu-saludo">Hola, <?php echo $usuario_nombre; ?></p>
                <a href="perfil.php" class="menu-opcion">Mi perfil</a>
                <a href="logout.php" class="menu-opcion">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="contenido">
        <div class="cabecera">
            <h2>Nueva sesión</h2>
            <a href="../dashboard.php" class="btn-ver">← Volver</a>
        </div>

        <?php if ($error != ""): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="tarjeta-form">
            <form method="POST">
                <label>Nombre de la sesión</label>
                <input type="text" name="descripcion" placeholder="Ej: Día de pierna, pecho y espalda..." required>

                <label>Fecha del entrenamiento</label>
                <input type="date" name="fecha" required>

                <button type="submit">Crear sesión</button>
            </form>
        </div>
    </div>

</body>
</html>