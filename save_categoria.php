<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') header('Location: admin_categorias.php');

if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) exit('CSRF inválido');

$nombre = trim($_POST['nombre']);
$slug = strtolower(preg_replace('/[^a-z0-9]+/','-',iconv('UTF-8','ASCII//TRANSLIT',$nombre)));
$slug = trim($slug,'-');

$stmt = $mysqli->prepare("INSERT INTO categorias (nombre, slug) VALUES (?, ?)");
$stmt->bind_param('ss', $nombre, $slug);
$stmt->execute();
$stmt->close();

header('Location: admin_categorias.php');
exit;
