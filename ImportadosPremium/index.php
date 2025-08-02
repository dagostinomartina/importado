<?php
session_start();
include("includes/conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Importados Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/estilos.css">
  <script src="js/funciones.js"></script>
</head>
<body>
  <?php include("includes/header.php"); ?>

  <h1 class="titulo-principal text-center my-4">Importados Premium</h1>

  <div class="container my-4">
    <div class="row">
      <?php
      $consulta = "SELECT * FROM productos";
      $datos = mysqli_query($conexion, $consulta);

      while ($fila = mysqli_fetch_array($datos)) {
        if (!empty($fila['imagen'])) {
          $imagenes = explode(",", $fila['imagen']);
          $idUnico = uniqid("carousel_");

          echo '
          <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
              <div id="' . $idUnico . '" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">';

          foreach ($imagenes as $index => $img) {
            $img = trim($img);
            if ($img !== '') {
              $active = ($index === 0) ? 'active' : '';
              echo '
                  <div class="carousel-item ' . $active . '">
                    <img src="imagenes/' . $img . '" class="d-block w-100" alt="' . $fila['prenda'] . '">
                  </div>';
            }
          }

          echo '
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#' . $idUnico . '" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#' . $idUnico . '" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Siguiente</span>
                </button>
              </div>

              <div class="card-body">
                <h5 class="card-title">' . $fila['prenda'] . ' - ' . $fila['marca'] . '</h5>
                <p class="card-text">Talle: ' . $fila['talle'] . '</p>
                <p class="card-text text-danger fw-bold">Precio: $' . $fila['precio'] . '</p>
                <button class="btn btn-primary" onclick="productoAgregado(\'' . $fila['prenda'] . '\')">Agregar</button>
              </div>
            </div>
          </div>';
        }
      }
      ?>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
