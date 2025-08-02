<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contacto - Importados Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1a1a1a, #d3d3d3);
      font-family: 'Poppins', sans-serif;
      color: red;
      min-height: 100vh;
      padding-top: 60px;
    }

    .contact-container {
      max-width: 600px;
      margin: auto;
      background-color: #2c2c2c;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }

    h1 {
      text-align: center;
      color: #dc3545;
      margin-bottom: 30px;
      font-weight: 700;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border-radius: 10px;
      border: none;
      font-size: 1rem;
      background-color: #444;
      color: white;
      resize: vertical;
      transition: background-color 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    textarea:focus {
      background-color: #5a5a5a;
      outline: none;
    }

    button[type="submit"] {
      background-color: #dc3545;
      color: white;
      font-weight: bold;
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #a71d2a;
    }
  </style>
</head>
<body>

  <div class="contact-container">
    <h1>Contacto</h1>
    <form method="post" action="enviar_consulta.php">
      <input type="text" name="nombre" placeholder="Tu nombre" required>
      <input type="email" name="email" placeholder="Tu email" required>
      <textarea name="mensaje" rows="5" placeholder="Tu mensaje" required></textarea>
      <button type="submit">Enviar</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include('includes/footer.php'); ?>
