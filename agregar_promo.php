<?php
require __DIR__ . '/includes/db.php';
session_start();

// VERIFICAR ADMIN
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    // IMAGEN
    $imagen = "";
    if (!empty($_FILES['imagen']['name'])) {

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        $imagen = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/" . $imagen);
    }

    // INSERT CORRECTO SEGÚN TU TABLA
    $stmt = $mysqli->prepare("
        INSERT INTO promociones (titulo, descripcion, imagen, activo, fecha)
        VALUES (?, ?, ?, 1, NOW())
    ");
    $stmt->bind_param("sss", $titulo, $descripcion, $imagen);
    $stmt->execute();

    header("Location: admin_promociones.php?ok=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Promoción</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <h2 class="text-center mb-4">Agregar Promoción</h2>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control mb-3" required>

        <label class="form-label">Descripción (opcional)</label>
        <textarea name="descripcion" class="form-control mb-3"></textarea>

        <label class="form-label">Imagen (opcional)</label>
        <input type="file" name="imagen" class="form-control mb-3">

        <button class="btn btn-success w-100">Guardar</button>
    </form>

</div>

</body>
</html>
