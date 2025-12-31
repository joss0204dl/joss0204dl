<?php
require __DIR__ . '/includes/db.php';

// Obtener categorías
$categorias = $mysqli->query("SELECT * FROM categorias ORDER BY nombre");

// =============================
// FILTRO POR CATEGORÍA
// =============================
$categoria_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

if ($categoria_id > 0) {
    // Productos filtrados
    $productos = $mysqli->query("
        SELECT p.*, c.nombre AS categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        WHERE p.categoria_id = $categoria_id
        ORDER BY p.nombre
    ");
} else {
    // Todos los productos
    $productos = $mysqli->query("
        SELECT p.*, c.nombre AS categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        ORDER BY c.nombre, p.nombre
    ");
}

if (!$productos) {
    die("Error SQL productos: " . $mysqli->error);
}

// Obtener ingredientes por producto
$ingredientes_por_producto = [];
$ingredientesRes = $mysqli->query("SELECT * FROM producto_ingredientes");

if (!$ingredientesRes) {
    die("Error SQL ingredientes: " . $mysqli->error);
}

while ($ing = $ingredientesRes->fetch_assoc()) {
    $ingredientes_por_producto[$ing['producto_id']][] = $ing['ingrediente'];
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="responsive.css">

    <meta charset="UTF-8">
    <title>Menú | Restaurante</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f8f9fa; padding-top:80px; }
        .producto-card { border-radius:10px; background:white; padding:15px; margin-bottom:25px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        .producto-img { width:100%; height:180px; object-fit:cover; border-radius:10px; }
        .ingredientes-box { background:#eefbf1; padding:10px; border-radius:8px; margin-top:10px; }
        .ingredientes-box ul { padding-left:20px; }
        .no-img { background:#ddd; display:flex; justify-content:center; align-items:center; height:180px; }

        /* Caja de ingredientes oculta al inicio */
.ingredientes-hover {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(25, 135, 84, 0.92); /* verde con transparencia */
    color: white;
    padding: 20px;
    border-radius: 14px;
    opacity: 0;
    visibility: hidden;
    transition: opacity .25s ease, visibility .25s ease;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: left;
}

/* Cuando el usuario pasa el mouse */
.producto-card:hover .ingredientes-hover {
    opacity: 1;
    visibility: visible;
}

    </style>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <h1 class="text-center mb-4">Nuestro Menú</h1>

    <!-- Categorías -->
    <div class="text-center mb-4">
        <?php mysqli_data_seek($categorias, 0); ?>
        <?php while ($cat = $categorias->fetch_assoc()): ?>
            <a href="menu.php?cat=<?php echo $cat['id']; ?>" 
                class="btn btn-outline-success mx-2"
                style="border-radius: 20px; padding:8px 18px;
                <?php echo ($categoria_id == $cat['id']) ? 'background:#198754;color:#fff;' : '' ?>">
                <?php echo htmlspecialchars($cat['nombre']); ?>
            </a>
        <?php endwhile; ?>

        <!-- Botón mostrar todo -->
        <a href="menu.php" 
            class="btn btn-outline-secondary mx-2"
            style="border-radius:20px; padding:8px 18px;
            <?php echo ($categoria_id == 0) ? 'background:#6c757d;color:#fff;' : '' ?>">
            Todos
        </a>
    </div>

    <div class="row">
<?php while ($p = $productos->fetch_assoc()): ?>
    <div class="col-md-4">
        <div class="producto-card">

            <!-- Imagen -->
            <?php if (!empty($p['imagen'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($p['imagen']); ?>" class="producto-img">
            <?php else: ?>
                <div class="producto-img no-img">Sin imagen</div>
            <?php endif; ?>

            <!-- Nombre -->
            <h4 class="mt-3"><?php echo htmlspecialchars($p['nombre']); ?></h4>

            <!-- Precio -->
            <p class="text-success fw-bold">$<?php echo number_format($p['precio'], 2); ?></p>

            <!-- Categoría -->
            <p class="text-muted">
                <strong><?php echo htmlspecialchars($p['categoria_nombre']); ?></strong>
            </p>

            <!-- Descripción -->
            <p><?php echo nl2br(htmlspecialchars($p['descripcion'])); ?></p>

            <!-- Ingredientes -->
           <?php if (!empty($ingredientes_por_producto[$p['id']])): ?>
    <div class="ingredientes-box">
        <h6><i class="bi bi-list-ul"></i> Ingredientes:</h6>

        <?php foreach ($ingredientes_por_producto[$p['id']] as $i => $ing): ?>
            <div class="form-check">
                <input class="form-check-input ingrediente-radio" 
                       type="radio" 
                       name="ingrediente_<?php echo $p['id']; ?>" 
                       value="<?php echo htmlspecialchars($ing); ?>"
                       <?php echo $i === 0 ? 'checked' : ''; ?>>
                <label class="form-check-label">
                    <?php echo htmlspecialchars($ing); ?>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>


            <!-- BOTÓN AGREGAR AL CARRITO (POST) -->
<!-- BOTÓN AGREGAR AL CARRITO (POST) -->
<form class="form-agregar-carrito mt-3"
      data-id="<?php echo $p['id']; ?>"
      data-nombre="<?php echo htmlspecialchars($p['nombre']); ?>"
      data-precio="<?php echo $p['precio']; ?>"
      data-categoria="<?php echo htmlspecialchars($p['categoria_nombre']); ?>"
      data-imagen="<?php echo htmlspecialchars($p['imagen']); ?>">

    <!-- ingrediente elegido -->
    <input type="hidden" class="ingrediente-elegido" value="">

    <button type="button" class="btn btn-success btn-add" style="width:100%; border-radius:8px;">
        <i class="bi bi-cart-plus"></i> Agregar al carrito
    </button>
</form>




        </div>
    </div>
<?php endwhile; ?>



    </div>

</div>

<script>
document.querySelectorAll('.form-agregar-carrito').forEach(form => {

    form.querySelector('.btn-add').addEventListener('click', function() {

        // INGREDIENTE SELECCIONADO
        let ingredienteSeleccionado = "";
        let radios = document.getElementsByName("ingrediente_" + form.dataset.id);

        radios.forEach(r => { if (r.checked) ingredienteSeleccionado = r.value; });

        // Enviar al backend
        let body = 
              "id=" + encodeURIComponent(form.dataset.id) +
            "&nombre=" + encodeURIComponent(form.dataset.nombre) +
            "&precio=" + encodeURIComponent(form.dataset.precio) +
            "&imagen=" + encodeURIComponent(form.dataset.imagen) +
            "&categoria=" + encodeURIComponent(form.dataset.categoria) +
            "&ingrediente=" + encodeURIComponent(ingredienteSeleccionado);

        fetch("agregar_carrito.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: body
        })
        .then(res => res.json())
        .then(data => {

            if (data.status === 'success') {

                // ALERTA
                let alerta = document.createElement("div");
                alerta.innerHTML = `
                    <div class="alert alert-success text-center" 
                         style="position:fixed; top:20px; right:20px; z-index:9999;">
                        Producto agregado al carrito
                    </div>`;
                document.body.appendChild(alerta);
                setTimeout(() => alerta.remove(), 1500);

                // ACTUALIZAR BURBUJA DEL CARRITO
                let badge = document.querySelector("#cart-count");
                if (badge) badge.innerText = data.total_carrito;

            } else {
                alert("Error: " + data.message);
            }
        });
    });

});
</script>




<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
