<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
$esAdmin = isset($_SESSION['admin']);
?>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Importados Premium</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>

          <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button">
      Productos
    </a>
    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdown">
      <li><a class="dropdown-item" href="productos.php?marca=Nike">Zapatillas Nike</a></li>
      <li><a class="dropdown-item" href="productos.php?marca=Jordan">Zapatillas Jordan</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item" href="productos.php">Todos los productos</a></li>
    </ul>
  </li>


          <li class="nav-item"><a class="nav-link" href="carrito.php">Carrito</a></li>
          <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
          <li class="nav-item"><a class="nav-link" href="historia.php">Nuestra Historia</a></li>

          <?php if ($esAdmin): ?>
            <li class="nav-item"><a class="nav-link text-danger fw-bold" href="abm.php">Panel Admin</a></li>
            <li class="nav-item"><a class="nav-link text-danger fw-bold" href="admin_login.php">Administrador</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
