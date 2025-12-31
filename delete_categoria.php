<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) header('Location: admin_categorias.php');
// Delete category (products will be cascade deleted by FK)
$stmt = $mysqli->prepare("DELETE FROM categorias WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
header('Location: admin_categorias.php');
exit;
