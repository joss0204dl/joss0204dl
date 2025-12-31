<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID de subcategoría no válido.");
}

$subcategoria_id = $_GET['id'];

// Obtener subcategoría
$stmt = $conn->prepare("SELECT * FROM subcategorias WHERE id = ?");
$stmt->bind_param("i", $subcategoria_id);
$stmt->execute();
$subcategoria = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$subcategoria) {
    die("Subcategoría no encontrada.");
}

// Si se agrega una opción
if (isset($_POST['agregar'])) {
    $nombre_opcion = $_POST['nombre_opcion'];
    $ingredientes = $_POST['ingredientes'];
    $precio = $_POST['precio'];

    $insert = $conn->prepare("
        INSERT INTO subcategoria_opciones (subcategoria_id, nombre_opcion, ingredientes, precio)
        VALUES (?, ?, ?, ?)
    ");
    $insert->bind_param("issd", $subcategoria_id, $nombre_opcion, $ingredientes, $precio);
    $insert->execute();
    $insert->close();

    header("Location: admin_subcategoria_opciones.php?id=$subcategoria_id");
    exit();
}

// Obtener opciones
$opciones = $conn->query("
    SELECT * FROM subcategoria_opciones 
    WHERE subcategoria_id = $subcategoria_id
    ORDER BY nombre_opcion ASC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Opciones de Subcategoría</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Opciones para: <b><?= $subcategoria['nombre'] ?></b></h2>

<a href="admin_subcategorias.php">← Volver a subcategorías</a>
<br><br>

<h3>Agregar nueva opción</h3>

<form method="POST">
    <label>Nombre de la opción:</label>
    <input type="text" name="nombre_opcion" required>

    <label>Ingredientes:</label>
    <textarea name="ingredientes" placeholder="Lista de ingredientes"></textarea>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01" min="0" required>

    <button type="submit" name="agregar">Agregar opción</button>
</form>

<hr>

<h3>Opciones registradas</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Opción</th>
        <th>Ingredientes</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>

    <?php while ($o = $opciones->fetch_assoc()): ?>
    <tr>
        <td><?= $o['nombre_opcion'] ?></td>
        <td><?= $o['ingredientes'] ?></td>
        <td>$<?= number_format($o['precio'], 2) ?></td>
        <td>
            <a href="admin_subcategoria_opciones_editar.php?id=<?= $o['id'] ?>">✏️ Editar</a> |
            <a onclick="return confirm('¿Eliminar opción?')" 
               href="eliminar_opcion.php?id=<?= $o['id'] ?>&subcategoria=<?= $subcategoria_id ?>">
               🗑️ Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
