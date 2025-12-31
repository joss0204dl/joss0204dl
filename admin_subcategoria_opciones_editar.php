<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID no válido.");
}

$id = $_GET['id'];

// Obtener opción actual
$stmt = $conn->prepare("SELECT * FROM subcategoria_opciones WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$opcion = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$opcion) {
    die("Opción no encontrada.");
}

$subcategoria_id = $opcion['subcategoria_id'];

// Guardar cambios
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre_opcion'];
    $ingredientes = $_POST['ingredientes'];
    $precio = $_POST['precio'];

    $update = $conn->prepare("
        UPDATE subcategoria_opciones 
        SET nombre_opcion = ?, ingredientes = ?, precio = ?
        WHERE id = ?
    ");
    $update->bind_param("ssdi", $nombre, $ingredientes, $precio, $id);
    $update->execute();
    $update->close();

    header("Location: admin_subcategoria_opciones.php?id=$subcategoria_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Opción</title>
</head>
<body>

<h2>Editar opción</h2>

<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre_opcion" value="<?= $opcion['nombre_opcion'] ?>" required>

    <label>Ingredientes:</label>
    <textarea name="ingredientes"><?= $opcion['ingredientes'] ?></textarea>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="<?= $opcion['precio'] ?>">

    <button name="guardar">Guardar cambios</button>
</form>

<br>
<a href="admin_subcategoria_opciones.php?id=<?= $subcategoria_id ?>">← Volver</a>

</body>
</html>
