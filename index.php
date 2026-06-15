<?php
session_start(); // Iniciamos la sesión

// Si el usuario ya está logueado, lo mandamos al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Si hay una cookie de "recordarme", iniciamos sesión automáticamente
if (isset($_COOKIE['recordar_usuario']) && !isset($_SESSION['usuario_id'])) {
    include 'config/db.php';
    $usuario_id_cookie = $_COOKIE['recordar_usuario'];

    $consulta = "SELECT * FROM usuarios WHERE id = '$usuario_id_cookie'";
    $resultado = mysqli_query($conexion, $consulta);
    $usuario = mysqli_fetch_assoc($resultado);

    if ($usuario) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        header("Location: dashboard.php");
        exit();
    }
}
$error = ""; // Variable para guardar mensajes de error

// Cuando el usuario envía el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/db.php'; // Conectamos a la base de datos

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscamos el usuario en la base de datos
    $consulta = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexion, $consulta);
    $usuario = mysqli_fetch_assoc($resultado);

    // Comprobamos si existe y si la contraseña es correcta
    if ($usuario && password_verify($password, $usuario['password'])) {
        // Guardamos sus datos en la sesión
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];

        // Si ha marcado "Recuérdame" creamos una cookie que dura 30 días
        if (isset($_POST['recordarme'])) {
            setcookie('recordar_usuario', $usuario['id'], time() + (30 * 24 * 60 * 60));
        }
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Email o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLog - Iniciar sesión</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-login">
    <div class="capa-oscura"></div>
    <div class="contenedor-form">
        <img src="img/logo.png" alt="FitLog logo" class="logo">
        <h1>TrackFit</h1>
        <p class="subtitulo">Inicia sesión para continuar</p>

        <!-- Mostramos el error si lo hay -->
        <?php if ($error != ""): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" placeholder="tu@email.com" required>

            <label>Contraseña</label>
        
            <input type="password" name="password" placeholder="••••••••" required>

            <div class="recordarme">
                <input type="checkbox" name="recordarme" id="recordarme">
                <label for="recordarme">Recuérdame</label>
            </div>

            <button type="submit">Entrar</button>
        </form>

        <p class="link-registro">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
    </div>

</body>
</html>