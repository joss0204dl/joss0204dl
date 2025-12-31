<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require_login();

$catsRes = $mysqli->query("SELECT * FROM categorias ORDER BY creado_en DESC");
$categorias = $catsRes ? $catsRes->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Gestión de Categorías - Admin</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    header {
      background-color: #198754
;
      color: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    header h1 { margin: 0; font-size: 1.6rem; }
    nav a {
      color: #ecf0f1;
      margin-left: 15px;
      text-decoration: none;
      transition: color 0.3s;
    }
    nav a:hover { color: #f39c12; }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .card {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    label { font-weight: bold; display: block; margin-top: 10px; }
    input, select, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      background-color: #27ae60;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
      transition: background-color 0.3s;
    }
    button:hover { background-color: #219150; }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #f8f9fa;
      font-weight: bold;
    }
    a.danger {
      color: #e74c3c;
      text-decoration: none;
      font-weight: 500;
    }
    a.danger:hover { color: #c0392b; }

    footer {
      text-align: center;
      padding: 15px;
      font-size: 0.9rem;
      color: #777;
    }
  </style>
</head>
<body>

  <header>
    <h1>Gestión de Categorías</h1>
    <nav>
      <a href="admin.php">Volver al panel</a>
      
    </nav>
  </header>

  <main class="container">

    <section class="card">
      <h2>Agregar nueva categoría</h2>
      <form action="save_categoria.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        <label>Nombre</label>
        <input name="nombre" required placeholder="Ejemplo: Bebidas, Postres, Hamburguesas...">
        <button type="submit">Agregar categoría</button>
      </form>
    </section>

    <section class="card">
      <h3>Categorías registradas</h3>
      <?php if (count($categorias) === 0): ?>
        <p>No hay categorías aún.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr><th>Nombre</th><th>Slug</th><th>Acciones</th></tr>
          </thead>
          <tbody>
            <?php foreach($categorias as $c): ?>
              <tr>
                <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                <td><?php echo htmlspecialchars($c['slug']); ?></td>
                <td>
                  <a href="edit_categoria.php?id=<?php echo $c['id']; ?>">✏️ Editar</a> |
                  <a class="danger" href="delete_categoria.php?id=<?php echo $c['id']; ?>" onclick="return confirm('¿Eliminar esta categoría? Se eliminarán los productos relacionados.');">🗑️ Eliminar</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>

  </main>

  <footer>Panel de Administración © <?php echo date('Y'); ?></footer>

</body>
</html>
