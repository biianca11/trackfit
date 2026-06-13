<?php
session_start(); // Iniciamos la sesión

// Si el usuario ya está logueado, lo mandamos al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$exito = "";

// Cuando el usuario envía el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/db.php'; // Conectamos a la base de datos

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // Comprobamos que las contraseñas coinciden
    if ($password != $password2) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Comprobamos si el email ya existe
        $consulta = "SELECT * FROM usuarios WHERE email = '$email'";
        $resultado = mysqli_query($conexion, $consulta);

        if (mysqli_num_rows($resultado) > 0) {
            $error = "Ese email ya está registrado";
        } else {
            // Encriptamos la contraseña antes de guardarla
            $password_segura = password_hash($password, PASSWORD_DEFAULT);

            // Insertamos el usuario en la base de datos
            $insertar = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$password_segura')";
            mysqli_query($conexion, $insertar);

            $exito = "¡Cuenta creada! Ya puedes iniciar sesión";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLog - Registro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="contenedor-form">
        <img src="img/logo.png" alt="FitLog logo" class="logo">
        <h1>FitLog</h1>
        <p class="subtitulo">Crea tu cuenta gratis</p>

        <!-- Mostramos error o éxito si los hay -->
        <?php if ($error != ""): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($exito != ""): ?>
            <p class="exito"><?php echo $exito; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Nombre</label>
            <input type="text" name="nombre" placeholder="Tu nombre" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="tu@email.com" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <label>Repite la contraseña</label>
            <input type="password" name="password2" placeholder="••••••••" required>

            <button type="submit">Crear cuenta</button>
        </form>

        <p class="link-registro">¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
    </div>

</body>
</html>