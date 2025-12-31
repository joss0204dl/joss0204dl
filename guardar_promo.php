<?php
require __DIR__ . '/includes/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$titulo = $_POST['titulo'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$fecha = date("Y-m-d H:i:s");

$imagenNombre = "";

// Si subieron imagen
if (!empty($_FILES['imagen']['name'])) {

    $dir = "uploads/";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $imagenNombre = time() . "_" . basename($_FILES['imagen']['name']);
    $ruta = $dir . $imagenNombre;

    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
}

// Guardar en BD
$stmt = $mysqli->prepare("INSERT INTO promociones (titulo, descripcion, imagen, fecha) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $titulo, $descripcion, $imagenNombre, $fecha);

if ($stmt->execute()) {
    header("Location: admin_promociones.php?ok=1");
} else {
    echo "Error al guardar: " . $stmt->error;
}
