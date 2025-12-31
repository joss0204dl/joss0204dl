<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
  $_SESSION['carrito'] = [];
}

// Calcular productos en el carrito
$total_carrito = array_sum(array_column($_SESSION['carrito'], 'cantidad'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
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
  </style>
</head>

<body>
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
