<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Nuestra Historia - Importados Premium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(to bottom, #1a1a1a, #aaa);
      color: red;
      font-family: 'Poppins', sans-serif;
      padding-top: 60px;
      min-height: 100vh;
    }

    .container {
      max-width: 700px;
      margin: auto;
      background-color: #2c2c2c;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.6);
      color: #f1f1f1;
    }

    .btn-historia {
      background-color: #dc3545; /* rojo Bootstrap danger */
      color: white;
      font-weight: bold;
      border: none;
      margin-bottom: 20px;
      transition: background-color 0.3s ease;
    }

    .btn-historia:hover {
      background-color: #a71d2a;
      color: white;
    }

    .collapse p {
      color: #f1f1f1;
    }

    h2 {
      color: #dc3545;
      font-weight: bold;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>

<div class="container text-center">
  <h2>Importados Premium</h2>
  <button
    class="btn btn-historia"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#historiaTexto"
    aria-expanded="false"
    aria-controls="historiaTexto"
  >
    Nuestra Historia
  </button>

  <div class="collapse" id="historiaTexto">
    <div class="mt-3 text-start">
      <p>
        Importados Premium nació con la visión de ofrecer zapatillas exclusivas y de alta calidad, destacando marcas reconocidas como Nike y Jordan.
        Con el tiempo, nos hemos consolidado como un referente en el mercado, fusionando estilo, tecnología y pasión por el deporte.
      </p>
      <p>
        Nuestro compromiso es brindar productos originales que inspiren a cada cliente a expresar su personalidad.
        Con un equipo profesional, constante innovación y atención personalizada, seguimos creciendo y adaptándonos a las tendencias para continuar
        siendo la mejor opción para los amantes de las zapatillas.
      </p>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include('includes/footer.php'); ?>
