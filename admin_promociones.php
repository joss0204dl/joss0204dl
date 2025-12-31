<?php
session_start();
require __DIR__ . "/includes/db.php";

/* ============================
   SOLO ADMIN
============================ */
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

/* ============================
   OBTENER PROMOCIONES
============================ */
$promos = $mysqli->query("SELECT * FROM promociones ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Promociones</title>

<style>
*{ box-sizing:border-box; font-family:'Poppins',sans-serif; }
body{ margin:0; background:#f5f6fa; }

/* Header */
header{
  background: linear-gradient(90deg,#198754,#4caf50);
  color:#fff;
  padding:1rem 2rem;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
header a{
  color:#fff;
  text-decoration:none;
  margin-left:1rem;
  font-weight:500;
}

/* Contenedor */
.container{
  max-width:1100px;
  margin:20px auto;
  padding:0 15px;
}

/* Card */
.card{
  background:#fff;
  border-radius:10px;
  padding:20px;
  margin-bottom:25px;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

/* Botones */
.btn{
  background:#198754;
  color:#fff!important;
  padding:8px 14px;
  border-radius:6px;
  text-decoration:none;
  display:inline-block;
  border:none;
  cursor:pointer;
  font-size:14px;
}
.btn:hover{ background:#146c43; }

.btn-red{ background:#c0392b!important; }
.btn-blue{ background:#0d6efd!important; }

/* Grid promociones */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:20px;
}

.promo-img{
  width:100%;
  height:180px;
  object-fit:cover;
  border-radius:8px;
  margin-bottom:10px;
}
</style>

</head>
<body>

<header>
    <h2>Gestión de Promociones</h2>
    <nav>
        <a href="admin.php">Volver al Panel</a>
        <a href="logout.php">Salir</a>
    </nav>
</header>

<div class="container">

<div class="card">
    <a href="agregar_promo.php" class="btn">+ Agregar nueva promoción</a>
</div>

<div class="grid">

<?php while ($p = $promos->fetch_assoc()): ?>
    <div class="card">

        <?php if ($p['imagen']): ?>
            <img src="uploads/<?= $p['imagen'] ?>" class="promo-img">
        <?php endif; ?>

        <h4><?= htmlspecialchars($p['titulo']) ?></h4>
        <p><?= nl2br(htmlspecialchars($p['descripcion'])) ?></p>

        <div style="margin-top:10px;">
            <a href="editar_promo.php?id=<?= $p['id'] ?>" class="btn btn-blue">Editar</a>
            <a href="eliminar_promo.php?id=<?= $p['id'] ?>"
               class="btn btn-red"
               onclick="return confirm('¿Eliminar promoción?');">
               Eliminar
            </a>
        </div>

    </div>
<?php endwhile; ?>

</div>

</div>

</body>
</html>
