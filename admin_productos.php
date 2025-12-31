<?php
session_start();
require __DIR__ . "/includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

/* ===============================================
   OBTENER CATEGORÍAS
================================================ */
$categorias = $mysqli->query("SELECT * FROM categorias ORDER BY nombre ASC");

/* ===============================================
   GUARDAR PRODUCTO NUEVO
================================================ */
if (isset($_POST['guardar'])) {

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria_id = $_POST['categoria_id'];
    $precio = $_POST['precio'];

    // Imagen
    $imagen = NULL;
    if (!empty($_FILES['imagen']['name'])) {
        $imagen = "img_" . time() . "_" . basename($_FILES["imagen"]["name"]);
        move_uploaded_file($_FILES["imagen"]["tmp_name"], __DIR__ . "/uploads/" . $imagen);
    }

    $stmt = $mysqli->prepare("
        INSERT INTO productos (nombre, descripcion, categoria_id, precio, imagen)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssids", $nombre, $descripcion, $categoria_id, $precio, $imagen);
    $stmt->execute();
    $producto_id = $mysqli->insert_id;
    $stmt->close();

    // Ingredientes
    $ingredientes = [$_POST['ing1'], $_POST['ing2'], $_POST['ing3'], $_POST['ing4']];
    foreach ($ingredientes as $ing) {
        if ($ing !== "") {
            $stmt2 = $mysqli->prepare("INSERT INTO producto_ingredientes (producto_id, ingrediente) VALUES (?, ?)");
            $stmt2->bind_param("is", $producto_id, $ing);
            $stmt2->execute();
            $stmt2->close();
        }
    }

    header("Location: admin_productos.php?msg=added");
    exit;
}

/* ===============================================
   ELIMINAR PRODUCTO
================================================ */
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    $mysqli->query("DELETE FROM producto_ingredientes WHERE producto_id = $id");

    $res = $mysqli->query("SELECT imagen FROM productos WHERE id=$id");
    if ($res && $img = $res->fetch_assoc()) {
        if ($img['imagen'] && file_exists(__DIR__ . "/uploads/" . $img['imagen'])) {
            unlink(__DIR__ . "/uploads/" . $img['imagen']);
        }
    }

    $mysqli->query("DELETE FROM productos WHERE id = $id");

    header("Location: admin_productos.php?msg=deleted");
    exit;
}

/* ===============================================
   OBTENER PRODUCTOS
================================================ */
$productos = $mysqli->query("
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Productos</title>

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

input, select{
  width:100%;
  padding:10px;
  border:1px solid #ccc;
  border-radius:6px;
  margin-bottom:10px;
}

.btn{
  background:#198754;
  color:#fff!important;
  padding:10px 15px;
  border-radius:6px;
  text-decoration:none;
  display:inline-block;
  border:none;
  cursor:pointer;
}
.btn:hover{ background:#146c43; }

.btn-red{ background:#c0392b!important; }

table{
  width:100%;
  border-collapse:collapse;
  background:white;
  border-radius:10px;
  overflow:hidden;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
table th, table td{
  padding:12px;
  border-bottom:1px solid #ddd;
}
table th{
  background:#198754;
  color:#fff;
}
tr:hover{ background:#f1f1f1; }
</style>

</head>
<body>

<header>
    <h2>Gestión de Productos</h2>
    <nav>
        <a href="admin.php">Volver al Panel</a>
        
    </nav>
</header>

<div class="container">

<?php if (isset($_GET['msg']) && $_GET['msg']=="added"): ?>
    <div class="card" style="color:green;">Producto agregado correctamente.</div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg']=="deleted"): ?>
    <div class="card" style="color:red;">Producto eliminado.</div>
<?php endif; ?>

<!-- =====================================================
     FORMULARIO PARA AGREGAR PRODUCTO
====================================================== -->
<div class="card">
    <h3>Agregar nuevo producto</h3>

    <form action="" method="POST" enctype="multipart/form-data">

        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="descripcion" placeholder="Descripción">

        <label>Categoría</label>
        <select name="categoria_id" required>
            <option value="">Selecciona una categoría</option>
            <?php while ($c = $categorias->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
            <?php endwhile; ?>
        </select>

        <input type="number" step="0.01" name="precio" placeholder="Precio" required>

        <label>Imagen (opcional):</label>
        <input type="file" name="imagen">

        <h4>Ingredientes</h4>
        <input type="text" name="ing1" placeholder="Ingrediente 1">
        <input type="text" name="ing2" placeholder="Ingrediente 2">
        <input type="text" name="ing3" placeholder="Ingrediente 3">
        <input type="text" name="ing4" placeholder="Ingrediente 4">

        <button type="submit" name="guardar" class="btn">Guardar producto</button>
    </form>
</div>

<!-- =====================================================
     TABLA DE PRODUCTOS
====================================================== -->
<div class="card">
<h3>Productos registrados</h3>

<table>
    <tr>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Ingredientes</th>
        <th>Acciones</th>
    </tr>

    <?php while ($p = $productos->fetch_assoc()): ?>

        <?php
        $ings = $mysqli->query("SELECT ingrediente FROM producto_ingredientes WHERE producto_id = ".$p['id']);
        $lista = [];
        while($i = $ings->fetch_assoc()) $lista[] = $i['ingrediente'];
        ?>

        <tr>
            <td><?= $p['imagen'] ? '<img src="uploads/'.$p['imagen'].'" width="60">' : 'Sin imagen' ?></td>
            <td><?= $p['nombre'] ?></td>
            <td><?= $p['categoria'] ?></td>
            <td>$<?= number_format($p['precio'],2) ?></td>
            <td><?= empty($lista) ? "—" : implode(", ", $lista) ?></td>
            <td>
                <a class="btn" href="admin_productos_editar.php?id=<?= $p['id'] ?>">Editar</a>
                <a class="btn btn-red" href="admin_productos.php?eliminar=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
            </td>
        </tr>

    <?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>
