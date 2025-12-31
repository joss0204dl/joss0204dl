<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <link rel="stylesheet" href="responsive.css">

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nuestra Historia - Restaurante FitFood</title>

  <!-- Fuentes y Bootstrap -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

  <style>
    

    h1, h2, h3, h4, h5 {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      color: #198754;
    }

    .historia-section img {
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.4s ease;
    }

    .historia-section img:hover {
      transform: scale(1.05);
    }

    
  </style>
</head>
<body>

  <!-- ✅ Incluir navbar global -->
  <?php include('navbar.php'); ?>

  <!-- 🏛️ Sección Historia -->
  <div class="container historia-section mt-5">
    <div class="row align-items-center mb-5">
      <div class="col-md-6" data-aos="fade-right">
        <h1 class="mb-4">Nuestra Historia</h1>
        <p>
          FitFood nació con la idea de transformar la forma en que disfrutamos la comida. 
          Desde el inicio, nos propusimos ofrecer platillos saludables, frescos y deliciosos, 
          siempre preparados con ingredientes de la mejor calidad.
        </p>
        <p>
          Creemos que la buena alimentación no solo nutre el cuerpo, sino también el alma. 
          Por eso, cada receta que elaboramos tiene el balance perfecto entre sabor y bienestar.
        </p>
      </div>
      <div class="col-md-6 text-center" data-aos="fade-left">
        <img src="imagenes/his.jpg" class="img-fluid historia-img" alt="Historia FitFood">
      </div>
    </div>

    <div class="row align-items-center flex-md-row-reverse">
      <div class="col-md-6" data-aos="fade-left">
        <h2 class="mb-4">Nuestra Filosofía</h2>
        <p>
          En FitFood estamos comprometidos con la sostenibilidad, apoyando a productores locales 
          y fomentando un estilo de vida consciente. Nuestro objetivo es que cada cliente encuentre 
          en nosotros un aliado para su bienestar.
        </p>
        <p>
          ¡Gracias por ser parte de nuestra historia! 
        </p>
      </div>
      <div class="col-md-6 text-center" data-aos="fade-right">
        <img src="imagenes/his2.jpg" class="img-fluid historia-img" alt="Filosofía FitFood">
      </div>
    </div>
  </div>

 <?php include("footer.php"); ?>


  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script>
    AOS.init({ duration: 1200, once: true });
  </script>
</body>
</html>
