<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $mysqli->prepare("SELECT * FROM productos WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();

if (!$product) {
  header('Location: admin_productos.php');
  exit;
}

$catsRes = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre");
$categorias = $catsRes ? $catsRes->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Editar producto</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      margin: 0;
      background: #f5f6fa;
      color: #333;
    }

    header {
      background: linear-gradient(90deg, #198754, #4caf50);
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    header h1 {
      font-size: 1.5rem;
      font-weight: 600;
      margin: 0;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      background: rgba(255,255,255,0.15);
      padding: 0.5rem 1rem;
      border-radius: 6px;
      transition: background 0.3s ease;
    }

    nav a:hover {
      background: rgba(255,255,255,0.3);
    }

    .container {
      max-width: 700px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      padding: 2rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    label {
      font-weight: 500;
      color: #198754;
      margin-bottom: 0.3rem;
    }

    input[type="text"],
    input[type="number"],
    select,
    textarea {
      padding: 0.7rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      width: 100%;
      transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: #198754;
      box-shadow: 0 0 0 3px rgba(25,135,84,0.2);
      outline: none;
    }

    textarea {
      min-height: 100px;
      resize: vertical;
    }

    button {
      background: #198754;
      color: #fff;
      border: none;
      padding: 0.8rem 1.5rem;
      font-weight: 500;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #157347;
    }

    img {
      margin-top: 0.5rem;
      height: 100px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid #ccc;
    }

    .image-preview {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
  </style>
</head>
<body>

  <header>
    <h1>Editar producto</h1>
    <nav><a href="admin_productos.php">⬅ Volver</a></nav>
  </header>

  <main class="container">
    <section class="card">
      <form action="update_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

        <div>
          <label>Nombre</label>
          <input name="nombre" type="text" required value="<?php echo htmlspecialchars($product['nombre']); ?>">
        </div>

        <div>
          <label>Descripción</label>
          <textarea name="descripcion"><?php echo htmlspecialchars($product['descripcion']); ?></textarea>
        </div>

        <div>
          <label>Categoría</label>
          <select name="categoria_id" required>
            <?php foreach($categorias as $c): ?>
              <option value="<?php echo $c['id']; ?>" <?php if($c['id']==$product['categoria_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($c['nombre']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label>Precio</label>
          <input name="precio" type="number" step="0.01" min="0" value="<?php echo number_format($product['precio'],2); ?>" required>
        </div>

        <div class="image-preview">
          <label>Imagen (subir para reemplazar)</label>
          <input name="imagen" type="file" accept="image/*">
          <?php if(!empty($product['imagen']) && file_exists(__DIR__.'/uploads/'.$product['imagen'])): ?>
            <p>Imagen actual:</p>
            <img src="uploads/<?php echo htmlspecialchars($product['imagen']); ?>" alt="Imagen actual del producto">
          <?php endif; ?>
        </div>

        <div style="margin-top:10px; text-align:right;">
          <button type="submit">💾 Actualizar producto</button>
        </div>
      </form>
    </section>
  </main>

</body>
</html>
