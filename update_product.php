<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: admin_productos.php');
  exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) {
  exit('CSRF inválido');
}

$id = (int)$_POST['id'];
$nombre = trim($_POST['nombre']);
$descripcion = trim($_POST['descripcion']);
$categoria_id = (int)$_POST['categoria_id'];
$precio = number_format((float)$_POST['precio'], 2, '.', '');

// Fetch existing product to know image
$stmt = $mysqli->prepare("SELECT imagen FROM productos WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$existing = $res->fetch_assoc();
$stmt->close();

$imagenNombre = $existing['imagen'];

// Handle new image upload
if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
  $tmp = $_FILES['imagen']['tmp_name'];
  $orig = basename($_FILES['imagen']['name']);
  $ext = pathinfo($orig, PATHINFO_EXTENSION);
  $allowed = ['jpg','jpeg','png','webp','gif'];
  if (in_array(strtolower($ext), $allowed)) {
    $newName = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads', 0755, true);
    move_uploaded_file($tmp, __DIR__.'/uploads/'.$newName);
    // delete old image if exists
    if (!empty($imagenNombre) && file_exists(__DIR__.'/uploads/'.$imagenNombre)) {
      @unlink(__DIR__.'/uploads/'.$imagenNombre);
    }
    $imagenNombre = $newName;
  }
}

$stmt = $mysqli->prepare("UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ? WHERE id = ?") or exit($mysqli->error);
$stmt->bind_param('issdsi', $categoria_id, $nombre, $descripcion, $precio, $imagenNombre, $id);
$stmt->execute();
$stmt->close();

header('Location: admin_productos.php');
exit;
