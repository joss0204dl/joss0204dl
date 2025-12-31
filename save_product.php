<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: admin_productos.php');
  exit;
}

if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) {
  exit("CSRF inválido");
}

$nombre = trim($_POST['nombre']);
$descripcion = trim($_POST['descripcion']);
$categoria_id = (int) $_POST['categoria_id'];
$subcategoria = trim($_POST['subcategoria']);
$precio = number_format((float)$_POST['precio'], 2, '.', '');
$imagenNombre = null;

/* Manejo de imagen */
if (!empty($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['imagen']['tmp_name'];
    $orig = basename($_FILES['imagen']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp','gif'];

    if (in_array($ext, $allow)) {
        $imagenNombre = bin2hex(random_bytes(8)) . "." . $ext;

        if (!is_dir(__DIR__.'/uploads')) {
            mkdir(__DIR__.'/uploads', 0755, true);
        }

        move_uploaded_file($tmp, __DIR__.'/uploads/'.$imagenNombre);
    }
}

$stmt = $mysqli->prepare("
  INSERT INTO productos (categoria_id, subcategoria, nombre, descripcion, precio, imagen)
  VALUES (?, ?, ?, ?, ?, ?)
") or exit($mysqli->error);

$stmt->bind_param("isssds", $categoria_id, $subcategoria, $nombre, $descripcion, $precio, $imagenNombre);
$stmt->execute();
$stmt->close();

header("Location: admin_productos.php");
exit;
