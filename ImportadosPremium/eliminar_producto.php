<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

include('includes/conexion.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header('Location: abm.php');
  exit();
}

$id = (int) $_GET['id'];

mysqli_query($conexion, "DELETE FROM productos WHERE id = $id");

header('Location: abm.php');
exit();
