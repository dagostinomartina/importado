<?php
$conexion = mysqli_connect("127.0.0.1", "root", "", "...");
mysqli_select_db($conexion, "importados");

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
