<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) header('Location: admin_productos.php');

// Get image name to delete
$stmt = $mysqli->prepare("SELECT imagen FROM productos WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if ($row && !empty($row['imagen']) && file_exists(__DIR__.'/uploads/'.$row['imagen'])) {
  @unlink(__DIR__.'/uploads/'.$row['imagen']);
}

$stmt = $mysqli->prepare("DELETE FROM productos WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

header('Location: admin_productos.php');
exit;
