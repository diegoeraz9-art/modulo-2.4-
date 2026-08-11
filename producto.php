<?php
include("conexxion.php");

if (isset($_POST['guardar'])) {

    $nombre = $_POST['nombre_produc'];
    $categoria = $_POST['cat_produc'];
    $precio = $_POST['precio_produc'];

    $sql = "INSERT INTO productos (nombre_produc, cat_produc, precio_produc)
            VALUES ('$nombre', '$categoria', '$precio')";

    if (mysqli_query($conexio, $sql)) {
        echo "<script>
                alert('Producto guardado correctamente');
              </script>";
    } else {
        echo "Error al guardar: " . mysqli_error($conexxio);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Producto</title>
</head>

<body>

<center>

<h1>REGISTRO DE PRODUCTOS</h1>

<form method="POST">

    <label>INGRESA EL NOMBRE DEL PRODUCTO</label><br>
    <input 
        type="text" 
        name="nombre_produc" 
        required 
        placeholder="DIGITA EL NOMBRE">
    <br><br>

    <label>INGRESA LA CATEGORÍA</label><br>
    <input 
        type="text" 
        name="cat_produc" 
        required 
        placeholder="DIGITA LA CATEGORÍA">
    <br><br>

    <label>INGRESA EL PRECIO DEL PRODUCTO</label><br>
    <input 
        type="number" 
        name="precio_produc" 
        step="0.01" 
        required 
        placeholder="DIGITA EL PRECIO">
    <br><br>

    <button type="submit" name="guardar">
        GUARDAR
    </button>

</form>

</center>

</body>
</html>