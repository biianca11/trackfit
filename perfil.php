<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

include 'config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$mensaje = "";

// Cuando el usuario guarda los cambios
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $peso = $_POST['peso'] != "" ? $_POST['peso'] : "NULL";
    $altura = $_POST['altura'] != "" ? $_POST['altura'] : "NULL";
    $objetivo = $_POST['objetivo'];

    $peso_sql = $peso == "NULL" ? "NULL" : "'$peso'";
    $altura_sql = $altura == "NULL" ? "NULL" : "'$altura'";

    $consulta = "UPDATE usuarios SET nombre = '$nombre', peso_kg = $peso_sql, altura_cm = $altura_sql, objetivo = '$objetivo' WHERE id = '$usuario_id'";
    mysqli_query($conexion, $consulta);

    // Actualizamos también el nombre guardado en la sesión
    $_SESSION['usuario_nombre'] = $nombre;

    $mensaje = "Perfil actualizado correctamente";
}

// Buscamos los datos actuales del usuario
$consulta = "SELECT * FROM usuarios WHERE id = '$usuario_id'";
$resultado = mysqli_query($conexion, $consulta);
$usuario = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackFit - Mi perfil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-dashboard">

    <nav>
        <div class="nav-logo">
            <img src="img/logo.png" alt="logo" class="logo-nav">
            <span>TrackFit</span>
        </div>
        <div class="nav-usuario">
            <img src="img/usuario.png" alt="usuario" class="icono-usuario">
            <div class="menu-usuario">
                <p class="menu-saludo">Hola, <?php echo $_SESSION['usuario_nombre']; ?></p>
                <a href="perfil.php" class="menu-opcion">Mi perfil</a>
                <a href="logout.php" class="menu-opcion">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="contenido">
        <div class="cabecera-centrada">
            <a href="dashboard.php" class="btn-ver btn-volver-flotante">← Volver</a>
            <h2>Mi perfil</h2>
        </div>

        <?php if ($mensaje != ""): ?>
            <p class="exito"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <div class="tarjeta-form">
            <form method="POST">
                <label>Nombre</label>
                <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

                <label>Email</label>
                <input type="email" value="<?php echo $usuario['email']; ?>" disabled>

                <label>Peso (kg)</label>
                <input type="number" name="peso" step="0.1" min="0" value="<?php echo $usuario['peso_kg'] ?? ''; ?>" placeholder="Ej: 70.5">

                <label>Altura (cm)</label>
                <input type="number" name="altura" min="0" value="<?php echo $usuario['altura_cm'] ?? ''; ?>" placeholder="Ej: 175">
                
                <label>Objetivo</label>
                <input type="text" name="objetivo" value="<?php echo $usuario['objetivo'] ?? ''; ?>" placeholder="Ej: Ganar masa muscular">

                <button type="submit">Guardar cambios</button>
            </form>
        </div>
    </div>

</body>
</html>