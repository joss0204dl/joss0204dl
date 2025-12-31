<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Validar datos obligatorios
if (isset($_POST['id'], $_POST['nombre'], $_POST['precio'])) {

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = floatval($_POST['precio']);
    $imagen = $_POST['imagen'] ?? null;

    // 🔥 NUEVO: categoría e ingrediente recibidos desde menu.php
    $categoria = $_POST['categoria'] ?? "Sin categoría";
    $ingrediente = $_POST['ingrediente'] ?? "";

    $productoNuevo = [
        "id" => $id,
        "nombre" => $nombre,
        "precio" => $precio,
        "cantidad" => 1,
        "imagen" => $imagen,
        "categoria" => $categoria,
        "ingrediente" => $ingrediente
    ];

    $encontrado = false;

    // Si ya existe en el carrito, solo aumenta cantidad
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id'] == $id && $item['ingrediente'] == $ingrediente) {
            // 🔥 Si tiene mismo ingrediente, suma cantidad
            $item['cantidad']++;
            $encontrado = true;
            break;
        }
    }

    // Si no existe, se agrega
    if (!$encontrado) {
        $_SESSION['carrito'][] = $productoNuevo;
    }

    // 🔥 TOTAL REAL DEL CARRITO
    $total = array_sum(array_column($_SESSION['carrito'], 'cantidad'));

    echo json_encode([
        "status" => "success",
        "total_carrito" => $total
    ]);
    exit;
}

// Error si no llegan los datos
echo json_encode([
    "status" => "error",
    "message" => "Datos incompletos"
]);
