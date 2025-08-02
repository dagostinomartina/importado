<?php
session_start();

// Procesar formulario si se envió
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    // Usuario fijo (puedes luego usar MySQL para múltiples usuarios)
    $usuario_valido = 'admin';
    $clave_valida = '1234';

    if ($usuario === $usuario_valido && $clave === $clave_valida) {
        $_SESSION['usuario'] = $usuario;
        header("Location: index.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - Importados Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom, #1a1a1a, #aaa);
      font-family: 'Poppins', sans-serif;
      color: white;
    }

    .login-container {
      max-width: 400px;
      margin: 100px auto;
      padding: 30px;
      background-color: #2c2c2c;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.6);
    }

    h2 {
      color: #dc3545;
      text-align: center;
      margin-bottom: 30px;
    }

    .form-control {
      background-color: #444;
      border: none;
      color: white;
    }

    .form-control:focus {
      background-color: #555;
      color: white;
    }

    .btn-rojo {
      background-color: #dc3545;
      border: none;
      font-weight: bold;
    }

    .btn-rojo:hover {
      background-color: #bb2d3b;
    }

    .error {
      color: #ffc107;
      text-align: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <h2>Iniciar Sesión</h2>

  <?php if (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST" action="login.php">
    <div class="mb-3">
      <label for="usuario" class="form-label">Usuario</label>
      <input type="text" class="form-control" id="usuario" name="usuario" required>
    </div>
    <div class="mb-3">
      <label for="clave" class="form-label">Contraseña</label>
      <input type="password" class="form-control" id="clave" name="clave" required>
    </div>
    <button type="submit" class="btn btn-rojo w-100">Ingresar</button>
  </form>
</div>

</body>
</html>
