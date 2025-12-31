<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
$total_carrito = array_sum(array_column($_SESSION['carrito'], 'cantidad'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FitFood</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    h1, h2, h3, h4, h5 { font-family: 'Playfair Display', serif; font-weight: 600; }
    .navbar { background: linear-gradient(90deg, #198754, #4caf50); padding: 0.5rem 1rem; }
    .navbar-brand img { height: 50px; }
    .nav-link { color: white !important; font-size: 0.95rem; margin: 0 5px; }
    .nav-link.active { font-weight: bold; text-decoration: underline; }
    footer { background: #f1f1f1; padding: 20px; margin-top: 40px; }
    footer a { color: #198754; margin: 0 10px; font-size: 1.3rem; }
    .card:hover { transform: scale(1.05); transition: 0.3s; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="imagenes/logo.png" alt="FitFood">
    </a>
    <button class="navbar-toggler border-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='menu.php'?'active':'' ?>" href="menu.php">Menú</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='promociones.php'?'active':'' ?>" href="promociones.php">Promociones</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='historia.php'?'active':'' ?>" href="historia.php">Historia</a></li>
      </ul>
      <a href="carrito.php" class="btn btn-warning btn-sm ms-2">🛒 Carrito (<?= $total_carrito ?>)</a>
      <a href="admin.php" class="btn btn-light btn-sm ms-2">🔑 Administración</a>
    </div>
  </div>
</nav>

<div style="margin-top:80px;"></div> <!-- espacio para que no se encime el navbar -->
