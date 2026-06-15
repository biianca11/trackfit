<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

include '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];
$sesion_id = $_GET['id']; // Cogemos el id de la sesión de la URL

// Buscamos la sesión
$consulta_sesion = "SELECT * FROM sesiones WHERE id = '$sesion_id' AND usuario_id = '$usuario_id'";
$resultado_sesion = mysqli_query($conexion, $consulta_sesion);
$sesion = mysqli_fetch_assoc($resultado_sesion);

// Si la sesión no existe o no es suya, lo mandamos al dashboard
if (!$sesion) {
    header("Location: ../dashboard.php");
    exit();
}

// Buscamos los ejercicios de esta sesión
$consulta_ejercicios = "SELECT * FROM ejercicios WHERE sesion_id = '$sesion_id'";
$resultado_ejercicios = mysqli_query($conexion, $consulta_ejercicios);

$error = "";
// Cuando el usuario elimina un ejercicio (llega por la URL, no por POST)
if (isset($_GET['eliminar_ejercicio'])) {
    $ejercicio_eliminar = $_GET['eliminar_ejercicio'];
    $borrar = "DELETE FROM ejercicios WHERE id = '$ejercicio_eliminar' AND sesion_id = '$sesion_id'";
    mysqli_query($conexion, $borrar);
    header("Location: ver.php?id=$sesion_id");
    exit();
}

// Cuando el usuario elimina una serie (llega por la URL)
if (isset($_GET['eliminar_serie'])) {
    $serie_eliminar = $_GET['eliminar_serie'];
    $borrar = "DELETE FROM series WHERE id = '$serie_eliminar'";
    mysqli_query($conexion, $borrar);
    header("Location: ver.php?id=$sesion_id");
    exit();
}

// Cuando el usuario añade un ejercicio
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre_ejercicio'])) {
    $nombre = $_POST['nombre_ejercicio'];
    $insertar = "INSERT INTO ejercicios (sesion_id, nombre) VALUES ('$sesion_id', '$nombre')";
    mysqli_query($conexion, $insertar);
    header("Location: ver.php?id=$sesion_id");
    exit();
}

// Cuando el usuario añade una serie a un ejercicio
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ejercicio_id'])) {
    $ejercicio_id = $_POST['ejercicio_id'];
    $repeticiones = $_POST['repeticiones'];
    $peso = $_POST['peso'];
    $insertar = "INSERT INTO series (ejercicio_id, repeticiones, peso_kg) VALUES ('$ejercicio_id', '$repeticiones', '$peso')";
    mysqli_query($conexion, $insertar);
    header("Location: ver.php?id=$sesion_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackFit - Ver sesión</title>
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
                <p class="menu-saludo">Hola, <?php echo $usuario_nombre; ?></p>
                <a href="perfil.php" class="menu-opcion">Mi perfil</a>
                <a href="logout.php" class="menu-opcion">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <div class="contenido">
        <div class="cabecera">
            <h2>Sesión del <?php echo $sesion['fecha']; ?></h2>
            <a href="../dashboard.php" class="btn-ver">← Volver</a>
        </div>

        <?php if ($sesion['descripcion'] != ""): ?>
            <p class="descripcion-sesion"><?php echo $sesion['descripcion']; ?></p>
        <?php endif; ?>

        <!-- Formulario para añadir ejercicio -->
        <div class="tarjeta-form" style="margin-bottom: 30px;">
            <h3 style="margin-bottom: 16px; color: #2a2a2a;">Añadir ejercicio</h3>
            <form method="POST">
                <label>Nombre del ejercicio</label>
                <input type="text" name="nombre_ejercicio" placeholder="Ej: Press de banca, Sentadilla..." required>
                <button type="submit">+ Añadir ejercicio</button>
            </form>
        </div>

        <!-- Lista de ejercicios -->
        <?php if (mysqli_num_rows($resultado_ejercicios) == 0): ?>
            <p class="sin-sesiones">Todavía no hay ejercicios en esta sesión.</p>
        <?php else: ?>
            <?php while ($ejercicio = mysqli_fetch_assoc($resultado_ejercicios)): ?>
                <div class="tarjeta-ejercicio">
                    <div class="cabecera-ejercicio">
                        <h3><?php echo $ejercicio['nombre']; ?></h3>
                        <a href="#" class="btn-eliminar-icono" onclick="abrirModalEjercicio('ver.php?id=<?php echo $sesion_id; ?>&eliminar_ejercicio=<?php echo $ejercicio['id']; ?>')">
                            <img src="../img/btn-eliminar.png" alt="Eliminar" class="icono-eliminar">
                        </a>
                    </div>

                    <!-- Series de este ejercicio -->
                    <?php
                    $consulta_series = "SELECT * FROM series WHERE ejercicio_id = '" . $ejercicio['id'] . "'";
                    $resultado_series = mysqli_query($conexion, $consulta_series);
                    ?>

                    <?php if (mysqli_num_rows($resultado_series) > 0): ?>
                        <table class="tabla-series">
                            <tr>
                                <th>Serie</th>
                                <th>Repeticiones</th>
                                <th>Peso (kg)</th>
                            </tr>
                            <?php $num_serie = 1; ?>
                            <?php while ($serie = mysqli_fetch_assoc($resultado_series)): ?>
                                <tr>
                                    <td><?php echo $num_serie; ?></td>
                                    <td><?php echo $serie['repeticiones']; ?></td>
                                    <td><?php echo $serie['peso_kg']; ?> kg</td>
                                    <td>
                                        <a href="ver.php?id=<?php echo $sesion_id; ?>&eliminar_serie=<?php echo $serie['id']; ?>" class="btn-eliminar-serie"></a>
                                            <img src="../img/basura.png" alt="Eliminar" class="icono-basura">
                                        </a>
                                    </td>
                                </tr>
                                <?php $num_serie++; ?>
                            <?php endwhile; ?>
                        </table>
                    <?php endif; ?>

                    <!-- Formulario para añadir serie -->
                    <form method="POST" class="form-serie">
                        <input type="hidden" name="ejercicio_id" value="<?php echo $ejercicio['id']; ?>">
                        <input type="number" name="repeticiones" placeholder="Reps" min="1" required>
                        <input type="number" name="peso" placeholder="Kg" min="0" step="0.5" required>
                        <button type="submit">+ Serie</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

<!-- Modal de confirmación para ejercicios -->
<div id="modal-confirmar-ejercicio" class="modal-fondo">
    <div class="modal-caja">
        <h3>¿Eliminar ejercicio?</h3>
        <p>Se eliminarán también todas sus series.</p>
        <div class="modal-botones">
            <button onclick="cerrarModalEjercicio()" class="btn-cancelar">Cancelar</button>
            <a id="link-confirmar-ejercicio" href="#" class="btn-eliminar-modal">Eliminar</a>
        </div>
    </div>
</div>

<script>
function abrirModalEjercicio(url) {
    document.getElementById('modal-confirmar-ejercicio').style.display = 'flex';
    document.getElementById('link-confirmar-ejercicio').href = url;
}

function cerrarModalEjercicio() {
    document.getElementById('modal-confirmar-ejercicio').style.display = 'none';
}
</script>
</body>
</html>