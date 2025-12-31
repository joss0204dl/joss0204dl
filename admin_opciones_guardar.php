<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}

include("conexion.php");

$sql = "SELECT o.id, o.nombre_opcion, o.precio, s.nombre AS subcategoria
        FROM subcategoria_opciones o
        INNER JOIN subcategorias s ON o.subcategoria_id = s.id
        ORDER BY s.nombre, o.nombre_opcion";

$result = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Opciones de Subcategorías</title>
</head>
<body>

<h2>Opciones de Subcategorías</h2>

<a href="admin_opciones_nueva.php">Agregar Nueva Opción</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Subcategoría</th>
        <th>Opción</th>
        <th>Precio</th>
    </tr>

    <?php while ($fila = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $fila['id'] ?></td>
        <td><?= $fila['subcategoria'] ?></td>
        <td><?= $fila['nombre_opcion'] ?></td>
        <td>$<?= $fila['precio'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
