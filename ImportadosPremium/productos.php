<?php
session_start();
$conexion = mysqli_connect("127.0.0.1", "root", "", "importados");

if (!$conexion) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}

$marca = isset($_GET['marca']) ? mysqli_real_escape_string($conexion, $_GET['marca']) : '';

if ($marca != '') {
    $consulta = "SELECT * FROM productos WHERE marca = '$marca'";
} else {
    $consulta = "SELECT * FROM productos";
}

$datos = mysqli_query($conexion, $consulta);

if (!$datos) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos - Importados Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/estilos.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom, #1a1a1a, #aaa);
      color: white;
      font-family: 'Poppins', sans-serif;
    }

    h2 {
      text-align: center;
      margin: 30px 0;
      font-weight: bold;
    }

    .card {
      background-color: #2c2c2c;
      border: none;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.5);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .card-title {
      color: #ffc107;
      font-weight: 600;
    }

    .btn-dark {
      background-color: #111;
      border: none;
    }
  </style>
</head>
<body>

<?php include("includes/header.php"); ?>

  <div class="container">
    <h2>
      Catálogo de Zapatillas
      <?php
        if ($marca != '') {
          echo " - Marca: " . htmlspecialchars($marca);
        }
      ?>
    </h2>
    <div class="row">
      <?php while($producto = mysqli_fetch_array($datos)) {
        $imagenes = explode(",", $producto['imagen']);
        $primeraImagen = trim($imagenes[0]);
      ?>
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="imagenes/<?php echo $primeraImagen; ?>" class="card-img-top" alt="Producto" style="height: 250px; object-fit: cover;">
            <div class="card-body">
              <h5 class="card-title"><?php echo $producto['prenda']; ?></h5>
              <p class="card-text"><strong>Marca:</strong> <?php echo $producto['marca']; ?></p>
              <p class="card-text"><strong>Talle:</strong> <?php echo $producto['talle']; ?></p>
              <p class="card-text"><strong>Precio:</strong> $<?php echo $producto['precio']; ?></p>
              <a href="detalle.php?id=<?php echo $producto['id']; ?>" class="btn btn-dark w-100">Ver Detalles</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
