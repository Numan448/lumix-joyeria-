<?php
include("config/conexion.php");
// Consultar los productos en la BD
$query_productos = mysqli_query($conn, "SELECT * FROM productos");

// CONFIGURACIÓN DE TU WHATSAPP
// Coloca tu número de teléfono real con el código de tu país. Ejemplo: 57 para Colombia, 52 para México, etc.
$mi_telefono = "573000000000"; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMIX | Joyería Laminada en Oro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <div class="logo">LUMIX</div>
    <nav>
        <a href="#inicio">Inicio</a>
        <a href="#categorias">Categorías</a>
        <a href="#lookbook">Colección</a>
        <a href="#catalogo">Catálogo</a>
        <a href="login.php" class="btn-login">Ingresar</a>
    </nav>
</header>

<section class="banner" id="inicio">
    <div class="contenido-banner">
        <h1>LUMIX</h1>
        <p>Joyería Laminada en Oro con Elegancia y Distinción</p>
        <a href="#catalogo" class="btn-comprar">Ver Colección</a>
    </div>
</section>

<section id="categorias">
    <h2>Nuestras Categorías</h2>
    <div class="grid">
        
        <div class="card-categoria" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1605100804763-247f67b3557e?q=80&w=600&auto=format&fit=crop'); background-size: cover; background-position: center;">
            <div class="categoria-info">
                <h3>Anillos</h3>
                <p>Diseños modernos para cada ocasión.</p>
            </div>
        </div>

        <div class="card-categoria" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?q=80&w=600&auto=format&fit=crop'); background-size: cover; background-position: center;">
            <div class="categoria-info">
                <h3>Cadenas</h3>
                <p>Cadenas de alta calidad y brillo.</p>
            </div>
        </div>

        <div class="card-categoria" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1611591437281-460bfbe1220a?q=80&w=600&auto=format&fit=crop'); background-size: cover; background-position: center;">
            <div class="categoria-info">
                <h3>Pulseras</h3>
                <p>Modelos exclusivos de dama y caballero.</p>
            </div>
        </div>
        
    </div>
</section>

<section id="lookbook" style="padding: 0;">
    <div style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?q=80&w=1920&auto=format&fit=crop') no-repeat center center/cover; height: 45vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: #fff; padding: 20px;">
        <h2 style="color: #fff; margin-bottom: 15px; font-weight: 300; letter-spacing: 4px;">Brillo que inspira</h2>
        <p style="max-width: 600px; font-size: 1.1rem; font-weight: 300; letter-spacing: 1px; color: #e0e0e0;">
            Cada una de nuestras piezas cuenta con un triple laminado en oro de 18 quilates, diseñado para resistir tu día a día manteniendo un acabado impecable.
        </p>
    </div>
</section>

<section id="catalogo">
    <h2>Productos Destacados</h2>
    <div class="grid">
        <?php while($row = mysqli_fetch_assoc($query_productos)): 
            // Formateamos el precio para el mensaje de texto
            $precio_formateado = number_format($row['precio'], 0, ',', '.');
            
            // Creamos un mensaje personalizado codificado para la URL de WhatsApp
            $mensaje_whatsapp = "Hola LUMIX, estoy interesado en adquirir la siguiente joya de lámina de oro: *" . $row['nombre'] . "* (" . $row['categoria'] . ") con un valor de $" . $precio_formateado . ". ¿Tienen disponibilidad?";
            $texto_url = urlencode($mensaje_whatsapp);
        ?>
        <div class="card">
            <div class="imagen-producto">
                <img src="assets/img/<?php echo $row['imagen']; ?>" alt="<?php echo $row['nombre']; ?>" onerror="this.src='https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?q=80&w=600&auto=format&fit=crop'">
            </div>
            <span class="categoria"><?php echo $row['categoria']; ?></span>
            <h3><?php echo $row['nombre']; ?></h3>
            <p><?php echo $row['descripcion']; ?></p>
            <div class="precio">$<?php echo $precio_formateado; ?></div>
            
            <a href="https://web.whatsapp.com/#=<?php echo $mi_telefono; ?>&text=<?php echo $texto_url; ?>" target="_blank" class="btn-card" style="display: block; text-align: center; text-decoration: none;">
                Comprar
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<footer>
    <h3>LUMIX JOYERÍA</h3>
    <p>Elegancia • Exclusividad • Distinción</p>
    <p>© 2026 Todos los derechos reservados</p>
</footer>

</body>
</html>