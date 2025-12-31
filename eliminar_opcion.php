<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !isset($_GET['subcategoria'])) {
    die("Parámetros inválidos.");
}

$id = $_GET['id'];
$subcategoria = $_GET['subcategoria'];

$stmt = $conn->prepare("DELETE FROM subcategoria_opciones WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: admin_subcategoria_opciones.php?id=$subcategoria");
exit();
