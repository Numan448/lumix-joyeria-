<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include("config/conexion.php");
$mensaje = "";

// Lógica para añadir producto
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conn, $_POST['descripcion']);
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $imagen = mysqli_real_escape_string($conn, $_POST['imagen']);

    $insertar = mysqli_query($conn, "INSERT INTO productos (nombre, descripcion, precio, categoria, imagen) VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$imagen')");
    
    if ($insertar) {
        $mensaje = "Producto agregado correctamente.";
    } else {
        $mensaje = "Error al agregar el producto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - LUMIX</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <div class="logo">LUMIX Admin</div>
    <nav>
        <a href="index.php" target="_blank">Ver Tienda</a>
        <a href="logout.php" style="color: #ff4d4d;">Cerrar Sesión</a>
    </nav>
</header>

<section style="margin-top: 40px;">
    <h2>Panel de Gestión de Inventario</h2>
    <p style="text-align: center;">Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></p>
    
    <div class="formulario" style="background: #f9f9f9; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h3>Agregar Nuevo Producto</h3><br>
        <?php if($mensaje): ?> <p style="color: green; font-weight: bold;"><?php echo $mensaje; ?></p><br> <?php endif; ?>
        
        <form action="" method="POST">
            <input type="text" name="nombre" placeholder="Nombre del Producto" required>
            <textarea name="descripcion" placeholder="Descripción de la joya" rows="3" required></textarea>
            <input type="number" step="0.01" name="precio" placeholder="Precio (ej: 150000)" required>
            
            <select name="categoria" style="width:100%; padding:15px; border:1px solid #ccc; border-radius:4px; margin-bottom:15px;">
                <option value="Anillos">Anillos</option>
                <option value="Cadenas">Cadenas</option>
                <option value="Pulseras">Pulseras</option>
                <option value="Aretes">Aretes</option>
            </select>

            <input type="text" name="imagen" placeholder="Nombre de la imagen (ej: anillo_oro.jpg)" required>
            <button type="submit" class="btn-form">Guardar Producto</button>
        </form>
    </div>
</section>

</body>
</html>