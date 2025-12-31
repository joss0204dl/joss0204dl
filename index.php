<?php
session_start();

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Calcular número de productos en el carrito
$total_carrito = array_sum(array_column($_SESSION['carrito'], 'cantidad'));

// Conexión a la base de datos
$mysqli = new mysqli("localhost", "root", "", "restaurante_db");
if ($mysqli->connect_errno) {
    die("Error en la conexión: " . $mysqli->connect_error);
}

// Obtener categorías
$res = $mysqli->query("SELECT c.id AS cat_id, c.nombre AS cat_nombre FROM categorias c ORDER BY c.nombre");
$cats = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="responsive.css">

  
  <title>FitFood</title>

  <!-- AOS CSS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">


  <!-- Fuentes Google -->
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@400;500&display=swap" rel="stylesheet">


  

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  

  <style>
/* ======== TIPOGRAFÍA GLOBAL ======== */
body {
  margin: 0;
  padding: 0;
  padding-top: 0; /* evita el espacio extra arriba */
  font-family: 'Poppins', sans-serif;
  font-size: 16px;
  line-height: 1.6;
  color: #333;
  background: linear-gradient(120deg, #ffffffff, #dcedc1, #ffffffff);
  background-size: 400% 400%;
  animation: moveBg 10s ease infinite;
}


/* ======== TÍTULOS ======== */
h1, h2 {
  font-family: 'Bebas Neue', sans-serif;
  letter-spacing: 1px;
  text-transform: uppercase;
  color: #067943ff; /* Verde principal de FitFood */
  margin-bottom: 0.5rem;
}

/* ======== SUBTÍTULOS ======== */
h3, h4, h5 {
  font-family: 'Roboto', sans-serif;
  font-weight: 500;
  color: #333;
  margin-bottom: 0.5rem;
}

/* ======== TEXTOS ======== */
p, li, a, span {
  font-family: 'Roboto', sans-serif;
  font-weight: 400;
  font-size: 1.05rem;
}

/* ======== DESTACADOS ======== */
strong {
  color: #198754;
}

/* ======== NAVBAR ======== */
.navbar {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1030;
      background: linear-gradient(90deg, #198754, #4caf50);
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      padding-top: 1rem;
      padding-bottom: 1rem;
      transition: all 0.3s ease;
    }

    .navbar-brand, .nav-link {
      color: white !important;
      font-size: 0.95rem;
      letter-spacing: 0.5px;
      transition: color 0.3s ease;
    }

    .nav-link:hover {
      color: #ffc107 !important;
    }

    .navbar-brand {
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      font-size: 1.3rem;
    }

    /* Burbuja del carrito */
    #cart-count {
      font-size: 0.7rem;
      padding: 4px 6px;
    }

/* ======== HERO SECTION ======== */
.hero-section {
  margin-top: 0;
  padding-top: 7rem; /* da espacio para que no tape el navbar */
}

/* ======== TARJETAS ======== */
.card {
  transition: transform 0.2s, box-shadow 0.2s;
  font-family: 'Poppins', sans-serif;
}
.card:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.card img {
  transition: transform 0.3s ease-in-out;
}
.card:hover img {
  transform: scale(1.1);
}

/* ======== BOTONES ======== */
.btn {
  transition: all 0.3s ease;
}
.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* ======== FOOTER ======== */
footer {
  font-family: 'Poppins', sans-serif;
  font-size: 0.9rem;
}
.social-icon:hover {
  color: #ffc107;
  transform: scale(1.2);
  transition: all 0.3s ease;
}
</style>

</head>
<body>
  <!-- Navbar -->
   <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php" style="padding: 0;">
        <img src="imagenes/fit.png" alt="FitFood" width="100" height="auto" class="d-inline-block align-text-top">
      </a>

      <button class="navbar-toggler border-white ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav text-center">
          <li class="nav-item"><a class="nav-link text-white px-3 <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">Inicio</a></li>
          <li class="nav-item"><a class="nav-link text-white px-3 <?= basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : '' ?>" href="menu.php">Menú</a></li>
          <li class="nav-item"><a class="nav-link text-white px-3 <?= basename($_SERVER['PHP_SELF']) == 'promociones.php' ? 'active' : '' ?>" href="promociones.php">Promociones</a></li>
          <li class="nav-item"><a class="nav-link text-white px-3 <?= basename($_SERVER['PHP_SELF']) == 'historia.php' ? 'active' : '' ?>" href="historia.php">Historia</a></li>
        </ul>
      </div>

      <!-- 🔥 Carrito siempre visible -->
      <ul class="navbar-nav ms-auto">
        <li class="nav-item position-relative">
          <a href="carrito.php" class="nav-link text-white position-relative">
            <i class="bi bi-cart3" style="font-size: 1.1rem;"></i>

            <!-- Contador dinámico -->
            <span id="cart-count" 
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
              <?= $total_carrito ?>
            </span>
          </a>
        </li>
      </ul>

    </div>
  </nav>


 <!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-between px-5">
  <div class="hero-text">
    <h1 class="fw-bold display-4">Te servimos el sabor que te encanta.</h1>
    <p class="text-muted fs-5 mb-4">
      Disfruta de nuestros platos recién hechos con los mejores ingredientes. Experimenta sabores que harán de cada comida una experiencia inolvidable..
    </p>
    <div class="d-flex gap-3 flex-wrap">
      <a href="menu.php" class="btn btn-dark rounded-pill px-4 py-2">Explorar Menu</a>
      <a href="historia.php" class="btn btn-outline-dark rounded-pill px-4 py-2">Historia</a>
    </div>

    <div class="mt-5 d-flex gap-4 flex-wrap text-center">
      <div>
        <h4 class="fw-bold mb-0">500+</h4>
        <p class="text-muted small">Clientes satisfechos</p>
      </div>
      <div>
        <h4 class="fw-bold mb-0">50+</h4>
        <p class="text-muted small">Más de 50 platos en el menú</p>
      </div>
      <div>
        <h4 class="fw-bold mb-0">4.9⭐</h4>
        <p class="text-muted small">Valoración de los clientes</p>
      </div>
    </div>
  </div>

  <div class="hero-image text-center">
    <div class="image-wrapper">
      <img src="imagenes/unoo.png" alt="Plato principal" class="img-fluid rounded-circle shadow-lg">
    </div>
  </div>
</section>

<!-- Estilos -->
<style>
.hero-section {
  min-height: 100vh; /* ocupa toda la altura visible */
  background: linear-gradient(135deg, #fff 60%, #f8f9fa);
  padding: 90px 5% 0 5%; /* deja espacio para el navbar fijo */
  display: flex;
  align-items: center;      /* centra verticalmente */
  justify-content: center;  /* centra horizontalmente */
  gap: 60px;
  flex-wrap: wrap;
  box-sizing: border-box;
  margin-bottom: 0;       /* elimina margen extra abajo */
  padding-bottom: 0;      /* elimina espacio interno extra */
}

.hero-text {
  max-width: 550px;
}

.hero-text h1 {
  font-size: 3.5rem;
  line-height: 1.2;
  text-transform: uppercase;
  color: #007a3d;
}

.image-wrapper {
  position: relative;
  width: 520px;
  height: 520px;
  display: flex;
  justify-content: center;
  align-items: center;
}

.image-wrapper img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
  border-radius: 50%;
}

.image-wrapper::before {
  content: '';
  position: absolute;
  width: 110%;
  height: 110%;
  border-radius: 50%;
  background: radial-gradient(circle at center, #f9f9f9 0%, #eaeaea 100%);
  z-index: -1;
}

.image-wrapper img:hover {
  transform: scale(1.07);
}

@media (max-width: 992px) {
  .hero-section {
    flex-direction: column;
    text-align: center;
    justify-content: center;
    padding: 7rem 2rem 2rem; /* ajusta espaciado superior e inferior */
  }

  .hero-text {
    max-width: 100%;
  }

  .image-wrapper {
    width: 380px;
    height: 380px;
    margin-top: 3rem;
  }
  .popular-section,
#popular,
section.popular {
  margin-top: 0;         
  padding-top: 2rem;      
  background: #fcfcfcff;      
}
}

</style>


<section class="popular-section my-5">
  <h2 class="section-title text-center mb-4">Platos más populares</h2>
  <div class="popular-grid d-flex flex-wrap justify-content-center gap-4">

    <!-- Tarjeta 1 -->
    <div class="card-popular">
      <div class="blob"></div>
      <div class="bg"></div>
      <img src="imagenes/popular1.jpg" alt="Pasta Carbonara">
      <h3>Ensalada Clasica</h3>
      <p>Ensalada fresca y colorida elaborada con una base de hojas verdes crujientes, acompañada de pasta tipo fusilli.</p>
      <div class="card-footer">
       
        
      </div>
    </div>

    <!-- Tarjeta 2 -->
    <div class="card-popular">
      <div class="blob"></div>
      <div class="bg"></div>
      <img src="imagenes/popular4.jpg" alt="Papas Fritas">
      <h3>Burrito</h3>
      <p>Crujientes, doradas y perfectamente sazonadas.</p>
      <div class="card-footer">
       
        
      </div>
    </div>

    <!-- Tarjeta 3 -->
    <div class="card-popular">
      <div class="blob"></div>
      <div class="bg"></div>
      <img src="imagenes/popular3.jpg" alt="Chicken Shawarma">
      <h3>Hot Cakes</h3>
      <p>Hotcakes dorados y esponjos. Acompañados de una selección fresca y colorida de frutas.</p>
      <div class="card-footer">
        
    </div>

  </div>
</section>

<style>
.popular-section {
  padding: 60px 8%;
  background: #ffffff;
  text-align: center;
  margin-top: 0;
}

.section-title {
  font-family: 'Bebas Neue', sans-serif; /* Usa la misma fuente que todo el sitio */
  font-size: 2.3rem;
  color: #1b5e20;
  font-weight: 700;
  margin-bottom: 40px;
}

.popular-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 2rem;
}

/* === Tarjetas con efecto blob y glass === */
.card-popular {
  position: relative;
  width: 320px;
  height: 420px;
  border-radius: 18px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-end;
  box-shadow: 10px 10px 25px rgba(0,0,0,0.15), -10px -10px 25px rgba(255,255,255,0.3);
  transition: transform 0.3s ease;
  cursor: pointer;
  font-family: inherit; /* 🔹 misma fuente */
}

.card-popular:hover {
  transform: translateY(-10px);
}

.card-popular .bg {
  position: absolute;
  top: 5px;
  left: 5px;
  width: calc(100% - 10px);
  height: calc(100% - 10px);
  z-index: 2;
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(20px);
  border-radius: 16px;
}

.card-popular .blob {
  position: absolute;
  z-index: 1;
  top: 50%;
  left: 50%;
  width: 200px;
  height: 300px;
  border-radius: 50%;
  background-color: #198754;
  opacity: 0.7;
  filter: blur(20px);
  animation: blob-bounce 6s infinite ease-in-out;
}

@keyframes blob-bounce {
  0% { transform: translate(-50%, -50%) translate3d(0, 0, 0); }
  25% { transform: translate(-50%, -50%) translate3d(60%, 0, 0); }
  50% { transform: translate(-50%, -50%) translate3d(60%, 60%, 0); }
  75% { transform: translate(-50%, -50%) translate3d(0, 60%, 0); }
  100% { transform: translate(-50%, -50%) translate3d(0, 0, 0); }
}

.card-popular img {
  width: 100%;
  height: 260px;
  object-fit: cover;
  border-radius: 14px 14px 0 0;
  z-index: 3;
}

.card-popular h3, 
.card-popular p,
.card-popular .card-footer,
.card-popular .rating {
  z-index: 3;
  position: relative;
  color: #333;
  font-family: inherit; /* 🔹 texto consistente */
}

.card-popular h3 {
  margin-top: 10px;
  font-size: 1.2rem;
  font-weight: 600;
}

.card-popular p {
  font-size: 0.95rem;
  color: #555;
  margin: 5px 10px;
}

.card-popular .rating {
  position: absolute;
  top: 10px;
  left: 15px;
  background-color: #ffc107;
  padding: 3px 8px;
  border-radius: 10px;
  font-size: 0.9rem;
  font-weight: bold;
}

.card-popular .card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 90%;
  padding-bottom: 10px;
}

.card-popular .price {
  font-weight: bold;
  color: #198754;
}

.card-popular .add-cart {
  background-color: #198754;
  border: none;
  color: white;
  border-radius: 50%;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.3s;
}

.card-popular .add-cart:hover {
  background-color: #157347;
}

/* 🔧 Elimina el espacio entre el hero y la sección de populares */
.hero-section {
  margin-bottom: 0;
  padding-bottom: 0;
}

.popular-section {
  margin-top: 0 !important;     /* quita el espacio arriba */
  padding-top: 2rem;            /* pequeño espacio visual opcional */
  background-color: #fff;       /* asegura continuidad del fondo */
}

</style>


  <!-- Sección Categorías -->
  <div class="container my-5">
    <h2 class="text-center mb-4"> Explora nuestras categorías</h2>
    <div class="row text-center g-4">
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-img-top overflow-hidden" style="max-height:300px;">
            <img src="iconos/ensaladas.jpg" class="img-fluid rounded-top" alt="Ensaladas">
          </div>
          <div class="card-body">
            <h5 class="fw-bold">Ensaladas</h5>
            <p class="text-muted">Frescas y nutritivas</p>
            <a href="menu.php?cat=1" class="btn btn-success btn-sm">Ver más</a>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-img-top overflow-hidden" style="max-height:300px;">
            <img src="iconos/agu.jpg" class="img-fluid rounded-top" alt="Smoothies">
          </div>
          <div class="card-body">
            <h5 class="fw-bold">Jugos</h5>
            <p class="text-muted">Refrescantes y naturales</p>
            <a href="menu.php?cat=2" class="btn btn-success btn-sm">Ver más</a>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-img-top overflow-hidden" style="max-height:300px;">
            <img src="iconos/panes.jpg" class="img-fluid rounded-top" alt="Bowls">
          </div>
          <div class="card-body">
            <h5 class="fw-bold">Tapas Selectas</h5>
            <p class="text-muted">Energía balanceada</p>
            <a href="menu.php?cat=4" class="btn btn-success btn-sm">Ver más</a>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-img-top overflow-hidden" style="max-height:300px;">
            <img src="iconos/postres.jpg" class="img-fluid rounded-top" alt="Snacks">
          </div>
          <div class="card-body">
            <h5 class="fw-bold">Postres</h5>
            <p class="text-muted">Ricos y saludables</p>
            <a href="menu.php?cat=5" class="btn btn-success btn-sm">Ver más</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  

 

  

  <!-- Acerca de nosotros -->
  <div class="container my-5">
    <h2 class="text-center mb-4">Acerca de Nosotros</h2>
    <p class="text-center text-muted">
      Somos un restaurante comprometido con tu bienestar. 
      Ofrecemos platillos elaborados con ingredientes frescos, locales y orgánicos, 
      buscando siempre la mejor experiencia saludable para ti y tu familia.
    </p>
  </div>

  <div class="carrusel">
    <div class="group">
    <div class="card"><img src="imagenes_slider/destacada1.jpg" alt="Plato 1"></div>
    <div class="card"><img src="imagenes_slider/destacada2.jpg" alt="Plato 2"></div>
    <div class="card"><img src="imagenes_slider/destacada3.jpg" alt="Plato 3"></div>
    <div class="card"><img src="imagenes_slider/destacada4.jpg" alt="Plato 4"></div>
    <div class="card"><img src="imagenes_slider/destacada5.jpg" alt="Plato 5"></div>
    <div class="card"><img src="imagenes_slider/destacada6.jpg" alt="Plato 6"></div>
  </div>
   <div aria-hidden class="group">
    <div class="card"><img src="imagenes_slider/destacada1.jpg" alt="Plato 1"></div>
    <div class="card"><img src="imagenes_slider/destacada2.jpg" alt="Plato 2"></div>
    <div class="card"><img src="imagenes_slider/destacada3.jpg" alt="Plato 3"></div>
    <div class="card"><img src="imagenes_slider/destacada4.jpg" alt="Plato 4"></div>
    <div class="card"><img src="imagenes_slider/destacada5.jpg" alt="Plato 5"></div>
    <div class="card"><img src="imagenes_slider/destacada6.jpg" alt="Plato 6"></div>
  </div>
  </div>

  <style>
  .carrusel {
    margin: 100px auto;
    width: 90%;
    background: none; /* Fondo azul general */
    border: none;
    display: flex;
    overflow: hidden; /* Oculta contenido fuera del área visible */
    border-radius: 1em;
    position: relative;
    height: 280px; /* Altura fija del carrusel (puedes ajustarla) */
  }

  .group {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1em;
    animation: spin 15s linear infinite;
  }

  .card {
    flex: 0 0 300px; /* Ancho fijo por imagen */
    height: 100%;
    border-radius: 0.5em;
    overflow: hidden;
    position: relative;
  }

  .card img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Hace que la imagen ocupe todo el espacio sin deformarse */
    display: block;
  }

  @keyframes spin {
    from { transform: translateX(0); }
    to { transform: translateX(-100%); }
  }

  
</style>



  <!-- Mapa -->
  <div class="container my-5">
    <h2 class="text-center mb-4">Nuestra Ubicación</h2>
    <div class="d-flex justify-content-center">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.2424713007667!2d-99.00769852581061!3d19.27181904579798!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ce1d004156743f%3A0xea8630445383351c!2sFitfood%20Vitalidad%20a%20tu%20puerta!5e0!3m2!1ses!2smx!4v1757299209166!5m2!1ses!2smx" 
        width="600" height="450" style="border:0; max-width:100%;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>

  <!-- Botón WhatsApp flotante -->
  <a href="https://api.whatsapp.com/send?phone=%2B5215560639781" target="_blank"
    style="position:fixed; bottom:20px; right:20px; background-color:#25D366; color:white; padding:15px 20px; border-radius:50px; font-size:18px; text-decoration:none; box-shadow:0 4px 6px rgba(0,0,0,0.3); display:flex; align-items:center;">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" style="width:25px; margin-right:10px;"> WhatsApp
  </a>

  <!-- Servicios a domicilio -->
 <div class="container my-5 servicios-domicilio">
    <h2 class="text-center mb-4">Servicios a Domicilio</h2>
    <div class="row text-center g-4">
      <div class="col-md-3">
        <img src="iconos/WhatsApp.png" alt="WhatsApp" >
        <h5 class="mt-2">WhatsApp</h5>
        <p>Pide tus platillos y te los llevamos rápido.</p>
      </div>
      <div class="col-md-3">
        <img src="iconos/uber.png" alt="Uber Eats">
        <h5 class="mt-2">Uber Eats</h5>
        <p>Encuéntranos en la app y recibe tu comida en casa.</p>
      </div>
      <div class="col-md-3">
        <img src="iconos/rappi.jpg" alt="Rappi" >
        <h5 class="mt-2">Rappi</h5>
        <p>Pide desde Rappi y disfruta tus platillos saludables.</p>
      </div>
      <div class="col-md-3">
        <img src="iconos/didi.png" alt="Didi Food" >
        <h5 class="mt-2">Didi Food</h5>
        <p>Disponible en Didi Food para entregas rápidas.</p>
      </div>
    </div>
  </div>

  <!-- Contacto -->
  <div class="container my-5">
    <h2 class="text-center mb-4">Contáctanos</h2>
    <div class="row">
      <div class="col-md-6">
        <h5>📍 Dirección</h5>
        <p>Francisco Javier Mina 34, La Asunción, Tláhuac, 13000 Ciudad de México, CDMX</p>
        <h5>📞 Teléfono</h5>
        <p>55 6063 9781</p>
        <h5>✉️ Email</h5>
        <p>fitfoodcdmx@gmail.com</p>
      </div>
      <div class="col-md-6">
        <h5>Envíanos un mensaje</h5>
        <form>
          <div class="mb-3">
            <input type="text" class="form-control" placeholder="Tu nombre" required>
          </div>
          <div class="mb-3">
            <input type="email" class="form-control" placeholder="Tu correo" required>
          </div>
          <div class="mb-3">
            <textarea class="form-control" rows="3" placeholder="Tu mensaje"></textarea>
          </div>
          <button type="submit" class="btn btn-success">Enviar</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer style="background: linear-gradient(90deg, #198754, #4caf50); color: white;" class="py-5 mt-5">
    <div class="container text-center">
      <p class="mb-3 fs-6">© <?= date("Y") ?> Restaurante FitFood. Todos los derechos reservados.</p>
      <div class="d-flex justify-content-center gap-4 mb-3">
        <a href="https://www.facebook.com/profile.php?id=61563530350527" target="_blank" class="text-white fs-4 social-icon"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/fitfoodcdmx" target="_blank" class="text-white fs-4 social-icon"><i class="bi bi-instagram"></i></a>
      
      </div>
      <p class="mb-0 fs-6">¡Disfruta la mejor comida saludable en la comodidad de tu hogar!</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>


</body>
</html>
