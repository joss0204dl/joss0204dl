<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.html");
    exit();
}

include("conexion.php");

// OBTENER SUBCATEGORÍAS
$sql = "SELECT * FROM subcategorias ORDER BY nombre ASC";
$subcategorias = $conexion->query($sql);

// GUARDAR NUEVA OPCIÓN
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $subcategoria_id = $_POST['subcategoria_id'];

    $insert = "INSERT INTO opciones_subcategorias (nombre, subcategoria_id) VALUES (?, ?)";
    $stmt = $conexion->prepare($insert);
    $stmt->bind_param("si", $nombre, $subcategoria_id);

    if ($stmt->execute()) {
        header("Location: admin_opciones_subcategorias.php");
        exit();
    } else {
        echo "Error al guardar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Opción</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include("admin_menu.php"); ?>

<div class="contenido">
    <h1>Agregar Nueva Opción</h1>

    <form action="" method="POST" class="formulario">
        <label>Nombre de la opción:</label>
        <input type="text" name="nombre" required>

        <label>Subcategoría:</label>
        <select name="subcategoria_id" required>
            <option value="">Seleccione...</option>
            <?php while ($sc = $subcategorias->fetch_assoc()) { ?>
                <option value="<?php echo $sc['id']; ?>">
                    <?php echo $sc['nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" class="btn">Guardar</button>
    </form>
</div>

</body>
</html>
