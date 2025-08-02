<?php
session_start();
include("includes/conexion.php");

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar producto al carrito si viene id por GET
if (isset($_GET['agregar'])) {
    $id = (int)$_GET['agregar'];
    if (!in_array($id, $_SESSION['carrito'])) {
        $_SESSION['carrito'][] = $id;
    }
    header("Location: carrito.php");
    exit;
}

// Eliminar producto si viene id por GET eliminar
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    if (($key = array_search($id, $_SESSION['carrito'])) !== false) {
        unset($_SESSION['carrito'][$key]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
    header("Location: carrito.php");
    exit;
}

// Obtener productos en el carrito
$carrito_ids = $_SESSION['carrito'];
$productos_carrito = [];

if (count($carrito_ids) > 0) {
    $ids_str = implode(',', $carrito_ids);
    $consulta = "SELECT * FROM productos WHERE id IN ($ids_str)";
    $resultado = mysqli_query($conexion, $consulta);

    while ($row = mysqli_fetch_assoc($resultado)) {
        $productos_carrito[] = $row;
    }
}

include("includes/header.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito - Importados Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1a1a1a, #d3d3d3);
      font-family: 'Poppins', sans-serif;
      color: red;
      min-height: 100vh;
      padding-top: 60px;
    }

    .carrito-container {
      max-width: 900px;
      margin: auto;
      background-color: #2c2c2c;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }

    h2 {
      text-align: center;
      color: #dc3545;
      margin-bottom: 30px;
      font-weight: 700;
    }

    .card {
      background-color: #1f1f1f;
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.4);
      transition: transform 0.3s ease;
      color: white;
    }

    .card:hover {
      transform: scale(1.03);
    }

    .card-title {
      color: #ffc107;
      font-weight: bold;
    }

    .btn-eliminar {
      background-color: #dc3545;
      color: white;
      font-weight: bold;
      border: none;
      width: 100%;
      padding: 10px 0;
      border-radius: 10px;
      transition: background-color 0.3s ease;
      cursor: pointer;
      text-align: center;
      display: inline-block;
      text-decoration: none;
    }

    .btn-eliminar:hover {
      background-color: #a71d2a;
      color: white;
      text-decoration: none;
    }

    .empty-message {
      text-align: center;
      font-size: 1.5rem;
      color: #eee;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<div class="carrito-container">
  <h2>Tu Carrito de Compras</h2>

  <?php if (count($productos_carrito) > 0): ?>
    <div class="row g-4">
      <?php foreach ($productos_carrito as $producto): ?>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="imagenes/<?php echo htmlspecialchars($producto['imagen']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($producto['prenda']); ?>" style="height: 250px; object-fit: cover;">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($producto['prenda']); ?></h5>
              <p class="card-text">Marca: <?php echo htmlspecialchars($producto['marca']); ?></p>
              <p class="card-text">Talle: <?php echo htmlspecialchars($producto['talle']); ?></p>
              <p class="card-text fw-bold text-danger">Precio: $<?php echo number_format($producto['precio'], 2, ',', '.'); ?></p>
              <a href="carrito.php?eliminar=<?php echo $producto['id']; ?>" class="btn-eliminar">Eliminar</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="empty-message">Tu carrito esta vacio.</p>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include("includes/footer.php"); ?>
