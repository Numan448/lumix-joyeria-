<?php
include("config/conexion.php");
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = mysqli_real_escape_string($conn, $_POST['correo']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM usuarios WHERE correo = '$correo'");
    
    if (mysqli_num_rows($query) > 0) {
        $usuario = mysqli_fetch_assoc($query);
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

            if ($usuario['rol'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "El correo no está registrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMIX | Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="body-login">

    <div class="contenedor-login">
        <h2>Iniciar Sesión</h2>
        
        <?php if($error): ?> 
            <p class="alerta-error"><?php echo $error; ?></p> 
        <?php endif; ?>
        
        <form action="" method="POST">
            <input type="email" name="correo" placeholder="Correo Electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" class="btn-form">Ingresar</button>
        </form>
        
        <p class="enlace-registro">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>

</body>
</html>