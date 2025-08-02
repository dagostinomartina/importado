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
$resultado = mysqli_query($conexion, "SELECT * FROM productos WHERE id = $id");
$producto = mysqli_fetch_assoc($resultado);

if (!$producto) {
  header('Location: abm.php');
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $prenda = mysqli_real_escape_string($conexion, $_POST['prenda']);
  $marca = mysqli_real_escape_string($conexion, $_POST['marca']);
  $talle = mysqli_real_escape_string($conexion, $_POST['talle']);
  $precio = floatval($_POST['precio']);

  if (!empty($_FILES['imagen']['name'])) {
    $imagen = basename($_FILES['imagen']['name']);
    move_uploaded_file($_FILES['imagen']['tmp_name'], "imagenes/" . $imagen);
    $query = "UPDATE productos SET prenda='$prenda', marca='$marca', talle='$talle', precio=$precio, imagen='$imagen' WHERE id=$id";
  } else {
    $query = "UPDATE productos SET prenda='$prenda', marca='$marca', talle='$talle', precio=$precio WHERE id=$id";
  }

  mysqli_query($conexion, $query);
  header('Location: abm.php');
  exit();
}

include('includes/header.php');
?>

<div class="container my-5">
  <h2 class="text-warning fw-bold mb-4">Editar Producto</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="prenda" class="form-label">Nombre del producto</label>
      <input type="text" name="prenda" id="prenda" class="form-control" value="<?php echo htmlspecialchars($producto['prenda']); ?>" required>
    </div>
    <div class="mb-3">
      <label for="marca" class="form-label">Marca</label>
      <input type="text" name="marca" id="marca" class="form-control" value="<?php echo htmlspecialchars($producto['marca']); ?>" required>
    </div>
    <div class="mb-3">
      <label for="talle" class="form-label">Talle</label>
      <input type="text" name="talle" id="talle" class="form-control" value="<?php echo htmlspecialchars($producto['talle']); ?>" required>
    </div>
    <div class="mb-3">
      <label for="precio" class="form-label">Precio</label>
      <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
    </div>
    <div class="mb-3">
      <label for="imagen" class="form-label">Cambiar Imagen (opcional)</label>
      <input type="file" name="imagen" id="imagen" class="form-control">
    </div>
    <button type="submit" class="btn btn-warning">Actualizar</button>
  </form>
</div>

<?php include('includes/footer.php'); ?>
