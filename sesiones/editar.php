<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$error = "";
$sesion_id = $_GET['id'];

// Buscamos la sesión para rellenar el formulario
$consulta = "SELECT * FROM sesiones WHERE id = '$sesion_id' AND usuario_id = '$usuario_id'";
$resultado = mysqli_query($conexion, $consulta);
$sesion = mysqli_fetch_assoc($resultado);

// Si la sesión no existe o no es suya, lo mandamos al dashboard
if (!$sesion) {
    header("Location: ../dashboard.php");
    exit();
}

// Cuando el usuario envía el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    $consulta = "UPDATE sesiones SET fecha = '$fecha', descripcion = '$descripcion' WHERE id = '$sesion_id' AND usuario_id = '$usuario_id'";
    $resultado = mysqli_query($conexion, $consulta);

    if ($resultado) {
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
    <title>TrackFit - Editar sesión</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="body-dashboard">

    <nav>
        <div class="nav-logo">
            <img src="../img/logo.png" alt="logo" class="logo-nav">
            <span>TrackFit</span>
        </div>
        <div class="nav-usuario">
            <img src="../img/usuario.png" alt="usuario" class="icono-usuario">
            <div class="menu-usuario">
                <p class="menu-saludo">Hola, <?php echo $_SESSION['usuario_nombre']; ?> 👋</p>
                <a href="../perfil.php" class="menu-opcion">Mi perfil</a>
                <a href="../logout.php" class="menu-opcion">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="contenido">
        <div class="cabecera">
            <h2>Editar sesión</h2>
            <a href="../dashboard.php" class="btn-ver">← Volver</a>
        </div>

        <?php if ($error != ""): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="tarjeta-form">
            <form method="POST">
                <label>Nombre de la sesión</label>
                <input type="text" name="descripcion" value="<?php echo $sesion['descripcion']; ?>" placeholder="Ej: Día de pierna, pecho y espalda...">

                <label>Fecha del entrenamiento</label>
                <input type="date" name="fecha" value="<?php echo $sesion['fecha']; ?>" required>

                <button type="submit">Guardar cambios</button>
            </form>
        </div>
    </div>

</body>
</html>