
<?php
include("includes/header.php");

include("includes/conexion.php");

$id = $_GET['id'];
$consulta = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $consulta);
$producto = mysqli_fetch_assoc($resultado);
?>

<div class="container mt-5">
  <div class="row">
    <div class="col-md-6">
      <img src="imagenes/<?php echo $producto['imagen']; ?>" class="img-fluid" alt="Producto">
    </div>
    <div class="col-md-6">
      <h2><?php echo $producto['prenda']; ?></h2>
      <p><strong>Marca:</strong> <?php echo $producto['marca']; ?></p>
      <p><strong>Talle:</strong> <?php echo $producto['talle']; ?></p>
      <p><strong>Precio:</strong> $<?php echo $producto['precio']; ?></p>
      <a href="carrito.php?id=<?php echo $producto['id']; ?>" class="btn btn-success">Agregar al Carrito</a>
    </div>
  </div>
</div>

<?php include("includes/footer.php"); ?>
