<?php
include("config/conexion.php");
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $correo = mysqli_real_escape_string($conn, $_POST['correo']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $verificar = mysqli_query($conn, "SELECT * FROM usuarios WHERE correo = '$correo'");
    if (mysqli_num_rows($verificar) > 0) {
        $mensaje = "El correo ya está registrado.";
    } else {
        $insertar = mysqli_query($conn, "INSERT INTO usuarios (nombre, correo, password, rol) VALUES ('$nombre', '$correo', '$password', 'cliente')");
        if ($insertar) {
            header("Location: login.php");
            exit();
        } else {
            $mensaje = "Error al registrar usuario.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMIX | Registro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="body-login">

    <div class="contenedor-login">
        <h2>Crear Cuenta</h2>
        
        <?php if($mensaje): ?> 
            <p class="alerta-error"><?php echo $mensaje; ?></p> 
        <?php endif; ?>
        
        <form action="" method="POST">
            <input type="text" name="nombre" placeholder="Nombre Completo" required>
            <input type="email" name="correo" placeholder="Correo Electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" class="btn-form">Registrarse</button>
        </form>
        
        <p class="enlace-registro">¿Ya tienes cuenta? <a href="login.php">Inicia Sesión</a></p>
    </div>

</body>
</html>