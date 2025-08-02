<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}

include('includes/header.php');
include('includes/conexion.php');

$productos = mysqli_query($conexion, "SELECT * FROM productos");
?>

<div class="container my-5">
  <h2 class="text-danger fw-bold mb-4 text-center">ABM - Administración de Productos</h2>
  <a href="crear_producto.php" class="btn btn-danger mb-4">Agregar Producto</a>

  <table class="table table-dark table-striped table-bordered align-middle text-center">
    <thead class="table-danger">
      <tr>
        <th>ID</th>
        <th>Imagen</th>
        <th>Prenda</th>
        <th>Marca</th>
        <th>Talle</th>
        <th>Precio</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($productos)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id']); ?></td>
          <td><img src="imagenes/<?php echo htmlspecialchars($row['imagen']); ?>" alt="Imagen <?php echo htmlspecialchars($row['prenda']); ?>" width="70" style="border-radius: 8px;"></td>
          <td><?php echo htmlspecialchars($row['prenda']); ?></td>
          <td><?php echo htmlspecialchars($row['marca']); ?></td>
          <td><?php echo htmlspecialchars($row['talle']); ?></td>
          <td>$<?php echo number_format($row['precio'], 2, ',', '.'); ?></td>
          <td>
            <a href="editar_producto.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm me-1">Editar</a>
            <a href="eliminar_producto.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que querés eliminarlo?')">Eliminar</a>
          </td>
        </tr>
      <?php } ?>
      <?php if(mysqli_num_rows($productos) === 0): ?>
        <tr>
          <td colspan="7" class="text-center text-warning">No hay productos cargados.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include('includes/footer.php'); ?>
