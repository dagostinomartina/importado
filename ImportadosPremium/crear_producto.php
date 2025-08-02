<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

include('includes/conexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $prenda = mysqli_real_escape_string($conexion, $_POST['prenda']);
  $marca = mysqli_real_escape_string($conexion, $_POST['marca']);
  $talle = mysqli_real_escape_string($conexion, $_POST['talle']);
  $precio = floatval($_POST['precio']);


  if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $imagen = basename($_FILES['imagen']['name']);
    $ruta = "imagenes/" . $imagen;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
  } else {
    $imagen = '';
  }

  $consulta = "INSERT INTO productos (prenda, marca, talle, precio, imagen)
               VALUES ('$prenda', '$marca', '$talle', $precio, '$imagen')";

  if (mysqli_query($conexion, $consulta)) {
    header('Location: abm.php');
    exit();
  } else {
    $error = "Error al guardar el producto: " . mysqli_error($conexion);
  }
}

include('includes/header.php');
?>

<div class="container my-5">
  <h2 class="text-danger fw-bold mb-4">Agregar Producto</h2>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="prenda" class="form-label">Nombre del producto</label>
      <input type="text" name="prenda" id="prenda" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="marca" class="form-label">Marca</label>
      <input type="text" name="marca" id="marca" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="talle" class="form-label">Talle</label>
      <input type="text" name="talle" id="talle" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="precio" class="form-label">Precio</label>
      <input type="number" step="0.01" name="precio" id="precio" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="imagen" class="form-label">Imagen</label>
      <input type="file" name="imagen" id="imagen" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-danger">Guardar</button>
  </form>
</div>

<?php include('includes/footer.php'); ?>
