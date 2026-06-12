<?php

include("../config/conexion.php");

if(isset($_POST['guardar'])){

$nombre=$_POST['nombre'];

$descripcion=
$_POST['descripcion'];

$precio=
$_POST['precio'];

$stock=
$_POST['stock'];

$categoria=
$_POST['categoria'];

$imagen=
$_FILES['imagen']['name'];

move_uploaded_file(

$_FILES['imagen']['tmp_name'],

"../assets/uploads/".$imagen

);

$sql="
INSERT INTO productos
(
nombre,
descripcion,
precio,
stock,
imagen,
categoria_id
)

VALUES

(
'$nombre',
'$descripcion',
'$precio',
'$stock',
'$imagen',
'$categoria'
)
";

mysqli_query(
$conn,
$sql
);
}
?>

<form
method="POST"
enctype="multipart/form-data">

<input
type="text"
name="nombre"
placeholder="Nombre">

<textarea
name="descripcion">
</textarea>

<input
type="number"
step="0.01"
name="precio">

<input
type="number"
name="stock">

<select
name="categoria">

<option value="1">
Anillos
</option>

<option value="2">
Pulseras
</option>

<option value="3">
Cadenas
</option>

<option value="4">
Aretes
</option>

<option value="5">
Dijes
</option>

<option value="6">
Relojes
</option>

</select>

<input
type="file"
name="imagen">

<button
name="guardar">

Guardar Producto

</button>

</form>