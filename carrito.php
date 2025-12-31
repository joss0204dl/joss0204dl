<?php
session_start();

$carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];

// ======================================================
// ELIMINAR PRODUCTO (POR ID + INGREDIENTE)
// ======================================================
if (isset($_GET['delete_id']) && isset($_GET['delete_ing'])) {

    $delete_id = $_GET['delete_id'];
    $delete_ing = $_GET['delete_ing'];

    foreach ($carrito as $i => $item) {
        if ($item['id'] == $delete_id && $item['ingrediente'] === $delete_ing) {
            unset($carrito[$i]);
            break;
        }
    }
    $_SESSION['carrito'] = array_values($carrito);
    header("Location: carrito.php");
    exit;
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f8f9fa; padding-top:80px; }

        .producto-card {
            background:white;
            border-radius:10px;
            padding:15px;
            margin-bottom:20px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .producto-img {
            width:100px;
            height:100px;
            object-fit:cover;
            border-radius:10px;
        }

        .categoria-tag {
            display:inline-block;
            padding:5px 10px;
            background:#e8f5e9;
            color:#2e7d32;
            border-radius:6px;
            font-size:13px;
            font-weight:bold;
        }

        .ingrediente-tag {
            display:inline-block;
            padding:4px 8px;
            background:#e3f2fd;
            color:#0d47a1;
            border-radius:6px;
            font-size:12px;
            margin-top:5px;
        }

        .form-box { 
            background:white; 
            padding:20px; 
            border-radius:10px; 
            margin-top:30px; 
            box-shadow:0 2px 10px rgba(0,0,0,0.1); 
        }
    </style>

    <script>
        function toggleDireccion() {
            let tipo = document.querySelector("input[name='entrega']:checked").value;
            let box = document.getElementById("direccion-box");

            box.style.display = (tipo === "domicilio") ? "block" : "none";
        }
    </script>

</head>
<body>
<body class="page-carrito">
  <?php include 'navbar.php'; ?>
  <!-- contenido del carrito -->
</body>


<div class="container">
    <h2 class="mb-4 text-center">Carrito</h2>

    <?php if (empty($carrito)): ?>

        <div class="alert alert-info text-center">Tu carrito está vacío.</div>
        <div class="text-center">
            <a href="menu.php" class="btn btn-success">Volver al menú</a>
        </div>

    <?php else: ?>

        <div class="text-end mb-3">
            <a href="carrito.php?vaciar=1" class="btn btn-danger">
                <i class="bi bi-trash"></i> Vaciar carrito
            </a>
        </div>

        <?php 
        $total = 0;
        foreach ($carrito as $item):
            $total += $item['precio'] * $item['cantidad'];
        ?>
            <div class="producto-card row align-items-center">

                <div class="col-md-3 text-center">
                    <?php if (!empty($item['imagen'])): ?>
                        <img src="uploads/<?php echo $item['imagen']; ?>" class="producto-img">
                    <?php else: ?>
                        <div class="producto-img bg-secondary text-white d-flex justify-content-center align-items-center">
                            Sin imagen
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <h4><?php echo htmlspecialchars($item['nombre']); ?></h4>

                    <!-- Categoria -->
                    <?php if (!empty($item['categoria'])): ?>
                    <span class="categoria-tag">
                        <?php echo htmlspecialchars($item['categoria']); ?>
                    </span>
                    <?php endif; ?>

                    <!-- Ingrediente -->
                    <?php if (!empty($item['ingrediente'])): ?>
                        <div class="ingrediente-tag">
                            Ingrediente: <?php echo htmlspecialchars($item['ingrediente']); ?>
                        </div>
                    <?php endif; ?>

                    <p class="mt-2">Cantidad: <strong><?php echo $item['cantidad']; ?></strong></p>

                    <p class="text-success fw-bold">
                        $<?php echo number_format($item['precio'], 2); ?>
                    </p>
                </div>

                <div class="col-md-3 text-end">
                    <a href="carrito.php?delete_id=<?php echo $item['id']; ?>&delete_ing=<?php echo urlencode($item['ingrediente']); ?>" 
                       class="btn btn-outline-danger">
                        <i class="bi bi-x-circle"></i> Quitar
                    </a>
                </div>

            </div>
        <?php endforeach; ?>

        <h3 class="text-end mt-4">Total: $<?php echo number_format($total, 2); ?></h3>

        <!-- FORMULARIO DE ENTREGA -->
        <form action="finalizar_compra.php" method="POST" class="form-box">

            <h4 class="mb-3">Información de entrega</h4>

            <!-- Tipo de entrega -->
            <div class="mb-3">
                <label class="form-label fw-bold">¿Dónde se entregará tu pedido?</label>

                <div>
                    <label>
                        <input type="radio" name="entrega" value="local" checked onchange="toggleDireccion()">
                        En el restaurante
                    </label>
                </div>

                <div>
                    <label>
                        <input type="radio" name="entrega" value="domicilio" onchange="toggleDireccion()">
                        A domicilio
                    </label>
                </div>
            </div>

            <!-- Nombre SIEMPRE visible -->
            <div class="mb-3">
                <label class="form-label">Nombre del cliente</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <!-- Dirección SOLO si es a domicilio -->
            <div id="direccion-box" style="display:none; margin-top:15px;">
                <h5>Dirección para entrega</h5>

                <div class="mb-3">
                    <label class="form-label">Calle</label>
                    <input type="text" name="calle" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Número</label>
                    <input type="text" name="numero" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Colonia</label>
                    <input type="text" name="colonia" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Referencias</label>
                    <textarea name="referencias" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <div class="text-end mt-3">
                <button class="btn btn-primary btn-lg">Finalizar pedido</button>
            </div>

        </form>

    <?php endif; ?>

    <link rel="stylesheet" href="responsive.css">

</div>

 <?php include("footer.php"); ?>
</body>
</html>
