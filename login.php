<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: login.html');
  exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  die("⚠️ Falta correo o contraseña.");
}

$stmt = $mysqli->prepare("SELECT id, nombre, email, password_hash, rol FROM usuarios WHERE email = ? LIMIT 1");
if (!$stmt) {
  die("Error preparando consulta: " . $mysqli->error);
}

$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
  die("❌ Usuario no encontrado: $email");
}

if (!password_verify($password, $user['password_hash'])) {
  die("❌ Contraseña incorrecta para $email");
}

// ✅ Éxito: guardar datos en sesión
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_name'] = $user['nombre'];
$_SESSION['user_role'] = $user['rol'];

// ✅ En lugar de mostrar texto, redirige a la animación
header("Location: loading.html");
exit;
