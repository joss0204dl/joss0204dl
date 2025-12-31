<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

// Obtener categorías
$catsRes = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias = $catsRes ? $catsRes->fetch_all(MYSQLI_ASSOC) : [];

// Productos recientes
$sql = "SELECT p.*, c.nombre AS categoria_nombre 
        FROM productos p
        JOIN categorias c ON p.categoria_id = c.id
        ORDER BY p.creado_en DESC LIMIT 8";
$productos = $mysqli->query($sql)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Administración</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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
header a{ color:#fff; text-decoration:none; margin-left:1rem; }

/* Contenedor */
.container{
  max-width:1100px;
  margin:20px auto;
  padding:0 15px;
}
.card{
  background:#fff;
  border-radius:10px;
  padding:20px;
  margin-bottom:25px;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

.btn{
  background:#198754;
  color:#fff!important;
  padding:10px 15px;
  border-radius:6px;
  text-decoration:none;
  display:inline-block;
  margin-right:10px;
}
.btn:hover{ background:#146c43; }

.btn-red{
  background:#c0392b!important;
}
</style>
</head>
<body>

<header>
  <h1>Panel de Administración</h1>
  <nav>
    <a href="index.php">Ver sitio</a>
    <form action="logout.php" method="post" style="display:inline;">
      <button class="btn btn-red" type="submit">Cerrar sesión</button>
    </form>
  </nav>
</header>

<div class="container">

  <div class="card">
    <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?> </h2>
    <p>Administra tu menú fácilmente.</p>

    <a class="btn" href="admin_categorias.php">Categorías</a>
  
    <a class="btn" href="admin_productos.php">Productos</a>

    <a class="btn" href="admin_promociones.php">promociones</a>


   

  </div>

  <div class="card">
    <h3>Productos recientes</h3>

    <table width="100%">
      <tr>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Acciones</th>
      </tr>

      <?php foreach ($productos as $p): ?>
      <tr>
        <td width="80">
          <?php if ($p['imagen'] && file_exists("uploads/".$p['imagen'])): ?>
            <img src="uploads/<?= $p['imagen'] ?>" style="width:70px; border-radius:6px;">
          <?php else: ?>
            <div style="width:70px;height:50px;background:#eee;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#888;">Sin</div>
          <?php endif; ?>
        </td>

        <td><?= htmlspecialchars($p['nombre']) ?></td>
        <td><?= htmlspecialchars($p['categoria_nombre']) ?></td>
        <td>$<?= number_format($p['precio'],2) ?></td>

        <td>
          <a class="btn" style="padding:5px 10px;" href="edit_product.php?id=<?= $p['id'] ?>">Editar</a>
          <a class="btn btn-red" style="padding:5px 10px;" href="delete_product.php?id=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar producto?');">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

</div>

</body>
</html>
