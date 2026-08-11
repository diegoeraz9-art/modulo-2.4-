<?php
include("conexion.php");

if (isset($_POST['enviar'])) {

    $nombre = $_POST['nombre_cliente'];
    $apellido = $_POST['apellido_cliente'];
    $fecha = $_POST['fnac_cliente'];
    $gmail = $_POST['gmail_cliente'];
    $telefono = $_POST['tel_cliente'];

    $sql = "INSERT INTO clientes
    (nombre_clientes, apellidos_clientes, fechanacimiento_cliente, gmail_cliente, tel_cliente)
    VALUES
    ('$nombre', '$apellido', '$fecha', '$gmail', '$telefono')";

    if (mysqli_query($conexion, $sql)) {
        echo "Cliente guardado correctamente";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Clientes</title>
</head>

<body>

<center>

<h1>REGISTRO DE CLIENTES</h1>

<form method="POST">

    <label>INGRESE NOMBRE DEL CLIENTE</label><br>
    <input type="text" name="nombre_cliente" required placeholder="DIGITA ACA EL NOMBRE">
    <br><br>

    <label>INGRESE EL APELLIDO DEL CLIENTE</label><br>
    <input type="text" name="apellido_cliente" required placeholder="DIGITA ACA EL APELLIDO">
    <br><br>

    <label>INGRESE FECHA DE NACIMIENTO</label><br>
    <input type="date" name="fnac_cliente" required>
    <br><br>

    <label>INGRESE EL CORREO ELECTRÓNICO DEL CLIENTE</label><br>
    <input type="email" name="gmail_cliente" required placeholder="DIGITA ACA EL GMAIL">
    <br><br>

    <label>INGRESE EL TELÉFONO DEL CLIENTE</label><br>
    <input type="number" name="tel_cliente" required placeholder="DIGITA ACA EL TELEFONO">
    <br><br>

    <label>GUARDAR LA INFORMACIÓN DEL CLIENTE</label><br>
    <button type="submit" name="enviar">ENVIAR</button>

</form>

</center>

</body>
</html>