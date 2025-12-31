<?php
session_start();
require __DIR__ . "/includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin_productos.php");
    exit;
}

$id = intval($_GET['id']);

/* ===============================================
   OBTENER PRODUCTO
================================================ */
$stmt = $mysqli->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();

if (!$producto) {
    echo "Producto no encontrado.";
    exit;
}

/* ===============================================
   CATEGORÍAS
================================================ */
$categorias = $mysqli->query("SELECT * FROM categorias ORDER BY nombre ASC");

/* ===============================================
   INGREDIENTES
================================================ */
$ings = $mysqli->query("SELECT * FROM producto_ingredientes WHERE producto_id = $id");
$ingredientes = [];
while ($row = $ings->fetch_assoc()) {
    $ingredientes[] = $row['ingrediente'];
}

/* ===============================================
   GUARDAR CAMBIOS
================================================ */
if (isset($_POST['guardar'])) {

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria_id = $_POST['categoria_id'];
    $precio = $_POST['precio'];

    // Imagen
    $imagen_final = $producto['imagen'];

    if (!empty($_FILES['imagen']['name'])) {

        // eliminar imagen vieja
        if ($producto['imagen'] && file_exists(__DIR__ . "/uploads/" . $producto['imagen'])) {
            unlink(__DIR__ . "/uploads/" . $producto['imagen']);
        }

        // guardar nueva
        $imagen_final = "img_" . time() . "_" . basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], __DIR__ . "/uploads/" . $imagen_final);
    }

    // ACTUALIZAR PRODUCTO
    $stmt = $mysqli->prepare("
        UPDATE productos
        SET nombre=?, descripcion=?, categoria_id=?, precio=?, imagen=?
        WHERE id=?
    ");
    $stmt->bind_param("ssidsi", $nombre, $descripcion, $categoria_id, $precio, $imagen_final, $id);
    $stmt->execute();
    $stmt->close();

    // INGREDIENTES → borrar y volver a insertar
    $mysqli->query("DELETE FROM producto_ingredientes WHERE producto_id = $id");

    $nuevos_ing = [$_POST['ing1'], $_POST['ing2'], $_POST['ing3'], $_POST['ing4']];

    foreach ($nuevos_ing as $ing) {
        if ($ing != "") {
            $stmt2 = $mysqli->prepare("
                INSERT INTO producto_ingredientes (producto_id, ingrediente)
                VALUES (?, ?)
            ");
            $stmt2->bind_param("is", $id, $ing);
            $stmt2->execute();
            $stmt2->close();
        }
    }

    header("Location: admin_productos.php?msg=updated");
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Producto</title>

<!-- MISMO DISEÑO QUE admin.php -->
<style>
*{ box-sizing:border-box; font-family:'Poppins',sans-serif; }
body{ margin:0; background:#f5f6fa; }

/* HEADER */
header{
  background: linear-gradient(90deg,#198754,#4caf50);
  color:#fff;
  padding:1rem 2rem;
  display:flex;
  justify-content:space-between;
  align-items:center;
}
header a{ color:#fff; text-decoration:none; margin-left:1rem; }

/* CONTENEDOR */
.container{
  max-width:900px;
  margin:25px auto;
  padding:0 15px;
}
.card{
  background:#fff;
  border-radius:12px;
  padding:25px;
  box-shadow:0 3px 8px rgba(0,0,0,0.1);
}

/* FORMULARIO */
label{ font-weight:600; margin-top:12px; display:block; }
input, textarea, select{
  width:100%;
  padding:10px;
  margin-top:5px;
  border:1px solid #ccc;
  border-radius:6px;
}
button{
  background:#198754;
  color:#fff;
  padding:10px 18px;
  border:none;
  border-radius:6px;
  margin-top:20px;
  cursor:pointer;
}
button:hover{ background:#146c43; }

.back-btn{
  display:inline-block;
  background:#c0392b;
  padding:10px 15px;
  color:#fff;
  border-radius:6px;
  text-decoration:none;
}
.back-btn:hover{ background:#922b21; }

/* IMAGEN */
.preview{
  margin:10px 0;
  border-radius:10px;
}
</style>

</head>
<body>

<header>
  <h2>Editar Producto</h2>
  <a href="admin_productos.php">⬅ Regresar</a>
</header>

<div class="container">

<div class="card">

<form action="" method="POST" enctype="multipart/form-data">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>

    <label>Descripción:</label>
    <textarea name="descripcion" rows="3"><?= $producto['descripcion'] ?></textarea>

    <label>Categoría:</label>
    <select name="categoria_id" required>
        <?php while ($c = $categorias->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= ($producto['categoria_id'] == $c['id']) ? "selected" : "" ?>>
                <?= $c['nombre'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>

    <label>Imagen actual:</label>
    <br>
    <?= $producto['imagen'] ? '<img class="preview" src="uploads/'.$producto['imagen'].'" width="150">' : 'Sin imagen' ?>

    <label>Subir nueva imagen:</label>
    <input type="file" name="imagen">

    <h3 style="margin-top:25px;">Ingredientes</h3>

    <input type="text" name="ing1" value="<?= $ingredientes[0] ?? '' ?>" placeholder="Ingrediente 1">
    <input type="text" name="ing2" value="<?= $ingredientes[1] ?? '' ?>" placeholder="Ingrediente 2">
    <input type="text" name="ing3" value="<?= $ingredientes[2] ?? '' ?>" placeholder="Ingrediente 3">
    <input type="text" name="ing4" value="<?= $ingredientes[3] ?? '' ?>" placeholder="Ingrediente 4">

    <button type="submit" name="guardar">💾 Guardar cambios</button>

</form>

</div>

</div>
</body>
</html>
