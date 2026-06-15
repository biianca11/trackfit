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

// Buscamos todos los ejercicios únicos del usuario con su progreso de peso
$consulta_progreso = "SELECT e.nombre, s.fecha, ser.peso_kg
                       FROM series ser
                       INNER JOIN ejercicios e ON ser.ejercicio_id = e.id
                       INNER JOIN sesiones s ON e.sesion_id = s.id
                       WHERE s.usuario_id = '$usuario_id'
                       ORDER BY e.nombre ASC, s.fecha ASC";

$resultado_progreso = mysqli_query($conexion, $consulta_progreso);

// Calculamos la racha de entrenamientos consecutivos
$consulta_fechas = "SELECT DISTINCT fecha FROM sesiones WHERE usuario_id = '$usuario_id' ORDER BY fecha DESC";
$resultado_fechas = mysqli_query($conexion, $consulta_fechas);

$fechas_entrenamiento = [];
while ($fila = mysqli_fetch_assoc($resultado_fechas)) {
    $fechas_entrenamiento[] = $fila['fecha'];
}

$racha = 0;

if (count($fechas_entrenamiento) > 0) {
    $hoy = new DateTime();
    $ultima_fecha = new DateTime($fechas_entrenamiento[0]);
    $diferencia = $hoy->diff($ultima_fecha)->days;

    // Solo contamos racha si la última sesión fue hoy o ayer
    if ($diferencia <= 1) {
        $racha = 1;
        $fecha_anterior = $ultima_fecha;

        for ($i = 1; $i < count($fechas_entrenamiento); $i++) {
            $fecha_actual = new DateTime($fechas_entrenamiento[$i]);
            $dias_diferencia = $fecha_anterior->diff($fecha_actual)->days;

            if ($dias_diferencia == 1) {
                $racha++;
                $fecha_anterior = $fecha_actual;
            } else {
                break;
            }
        }
    }
}

// Agrupamos los datos por nombre de ejercicio
$progreso = [];
while ($fila = mysqli_fetch_assoc($resultado_progreso)) {
    $nombre = $fila['nombre'];
    if (!isset($progreso[$nombre])) {
        $progreso[$nombre] = [
            'fechas' => [],
            'pesos' => []
        ];
    }
    $progreso[$nombre]['fechas'][] = $fila['fecha'];
    $progreso[$nombre]['pesos'][] = $fila['peso_kg'];
}

$nombres_ejercicios = array_keys($progreso);
?>


<!DOCTYPE html>
<html lang="es">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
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
        <div class="nav-usuario">
            <img src="img/usuario.png" alt="usuario" class="icono-usuario">
            <div class="menu-usuario">
                <p class="menu-saludo">Hola, <?php echo $usuario_nombre; ?></p>
                <a href="perfil.php" class="menu-opcion">Mi perfil</a>
                <a href="logout.php" class="menu-opcion">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="contenido">
        <div class="dashboard-grid">

            <!-- Columna izquierda: racha y gráficas -->
            <div class="columna-izquierda">
                <div class="tarjeta-racha">
                    <h3>🔥 Racha de entrenamientos</h3>
                    <p class="racha-numero"><?php echo $racha; ?> <?php echo $racha == 1 ? 'día' : 'días'; ?></p>
                    <?php if ($racha == 0): ?>
                        <p class="racha-mensaje">¡Entrena hoy para empezar una racha!</p>
                    <?php elseif ($racha >= 3): ?>
                        <p class="racha-mensaje">¡Sigue así, lo estás petando! 💪</p>
                    <?php else: ?>
                        <p class="racha-mensaje">¡Vas muy bien, no la rompas!</p>
                    <?php endif; ?>
                </div>

                <div class="tarjeta-grafica">
                    <h3>Progreso por ejercicio</h3>
                    <?php if (empty($nombres_ejercicios)): ?>
                        <p class="sin-sesiones">Todavía no hay datos suficientes para mostrar el progreso.</p>
                    <?php else: ?>
                        <div class="carrusel-controles">
                            <button id="btnAnterior" class="btn-carrusel">
                                <img src="img/flecha-izquierda.png" alt="Anterior" class="icono-flecha">
                            </button>
                            <span id="nombreEjercicioActual" class="nombre-ejercicio-actual"></span>
                            <button id="btnSiguiente" class="btn-carrusel">
                                <img src="img/flecha-derecha.png" alt="Siguiente" class="icono-flecha">
                            </button>
                        </div>
                        <canvas id="graficaProgreso"></canvas>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Columna derecha: lista de sesiones -->
            <div class="columna-derecha">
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
                                    <h3><?php echo $sesion['descripcion']; ?></h3>
                                    <p><?php echo $sesion['fecha']; ?></p>
                                </div>
                                <div class="botones-tarjeta">
                                    <a href="sesiones/ver.php?id=<?php echo $sesion['id']; ?>" class="btn-ver">Ver</a>
                                    <a href="sesiones/editar.php?id=<?php echo $sesion['id']; ?>" class="btn-editar">Editar</a>
                                    <a href="#" class="btn-eliminar-icono" onclick="abrirModal('sesiones/eliminar.php?id=<?php echo $sesion['id']; ?>')">
                                        <img src="img/btn-eliminar.png" alt="Eliminar" class="icono-eliminar">
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal de confirmación -->
    <div id="modal-confirmar" class="modal-fondo">
        <div class="modal-caja">
            <h3>¿Eliminar sesión?</h3>
            <p>Esta acción no se puede deshacer.</p>
        <div class="modal-botones">
            <button onclick="cerrarModal()" class="btn-cancelar">Cancelar</button>
            <a id="link-confirmar" href="#" class="btn-eliminar-modal">Eliminar</a>
    </div>
</div>
<?php if (!empty($nombres_ejercicios)): ?>
<script>
    const datosProgreso = <?php echo json_encode($progreso); ?>;
    const nombresEjercicios = <?php echo json_encode($nombres_ejercicios); ?>;

    let indiceActual = 0;
    let grafica;

    function dibujarGrafica(indice) {
        const nombre = nombresEjercicios[indice];
        const datos = datosProgreso[nombre];

        document.getElementById('nombreEjercicioActual').textContent = nombre;

        const ctx = document.getElementById('graficaProgreso');

        // Si ya hay una gráfica dibujada, la destruimos antes de crear otra
        if (grafica) {
            grafica.destroy();
        }

        grafica = new Chart(ctx, {
            type: 'line',
            data: {
                labels: datos.fechas,
                datasets: [{
                    label: 'Peso (kg)',
                    data: datos.pesos,
                    borderColor: '#c8dc3c',
                    backgroundColor: '#c8dc3c',
                    tension: 0.2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
    }

    // Dibujamos la primera gráfica al cargar
    dibujarGrafica(indiceActual);

    // Botón siguiente
    document.getElementById('btnSiguiente').addEventListener('click', function() {
        indiceActual++;
        if (indiceActual >= nombresEjercicios.length) {
            indiceActual = 0; // Volvemos al principio
        }
        dibujarGrafica(indiceActual);
    });

    // Botón anterior
    document.getElementById('btnAnterior').addEventListener('click', function() {
        indiceActual--;
        if (indiceActual < 0) {
            indiceActual = nombresEjercicios.length - 1; // Vamos al último
        }
        dibujarGrafica(indiceActual);
    });
</script>
<?php endif; ?>
</body>
<script>
function abrirModal(url) {
    document.getElementById('modal-confirmar').style.display = 'flex';
    document.getElementById('link-confirmar').href = url;
}

function cerrarModal() {
    document.getElementById('modal-confirmar').style.display = 'none';
}
</script>
</html>