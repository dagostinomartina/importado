<?php
include("includes/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $nombre = mysqli_real_escape_string($conexion, trim($_POST['nombre']));
    $email = mysqli_real_escape_string($conexion, trim($_POST['email']));
    $mensaje = mysqli_real_escape_string($conexion, trim($_POST['mensaje']));


    if ($nombre == "" || $email == "" || $mensaje == "") {
        echo "<script>
                alert('Por favor completa todos los campos.');
                window.history.back();
              </script>";
        exit;
    }

    /
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
                alert('Por favor ingresa un email válido.');
                window.history.back();
              </script>";
        exit;
    }

    $consulta = "INSERT INTO consultas (nombre, email, mensaje)
                 VALUES ('$nombre', '$email', '$mensaje')";

    if (mysqli_query($conexion, $consulta)) {
        echo "<script>
                alert('Gracias por tu consulta. Te responderemos pronto.');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Error al enviar el mensaje. Intenta nuevamente.');
                window.history.back();
              </script>";
    }
} else {

    header("Location: contacto.php");
    exit;
}
?>
