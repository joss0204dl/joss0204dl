<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $mysqli->prepare("SELECT * FROM categorias WHERE id = ? LIMIT 1");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
$c = $res->fetch_assoc();
$stmt->close();
if (!$c) header('Location: admin_categorias.php');
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/><title>Editar categoría</title>
<link rel="stylesheet" href="css/styles.css"></head><body>
<header><h1>Editar categoría</h1><nav><a href="admin_categorias.php">Volver</a></nav></header>
<main class="container">
  <section class="card">
    <form action="update_categoria.php" method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
      <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
      <label>Nombre</label>
      <input name="nombre" required value="<?php echo htmlspecialchars($c['nombre']); ?>">
      <div style="margin-top:8px;"><button type="submit">Actualizar</button></div>
    </form>
  </section>
</main>
</body></html>
