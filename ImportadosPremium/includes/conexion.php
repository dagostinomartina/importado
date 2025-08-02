<?php
$conexion = mysqli_connect("127.0.0.1", "root", "", "...");
mysqli_select_db($conexion, "importados");


if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
