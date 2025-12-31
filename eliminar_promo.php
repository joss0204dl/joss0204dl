<?php
require __DIR__ . '/includes/db.php';
session_start();

if (!isset($_SESSION['admin'])) { exit; }

$id = intval($_GET['id']);
$mysqli->query("DELETE FROM promociones WHERE id = $id");

header("Location: admin_promociones.php");
exit;
