<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/includes/db.php';

// Obtener promociones activas
$promos = $mysqli->query("SELECT * FROM promociones WHERE activo = 1 ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="responsive.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promociones | Restaurante FitFood</title>

    <!-- Google Fonts y Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 90px; /* espacio para navbar fijo */
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: #198754;
            font-weight: 700;
        }

        .promo-card {
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .promo-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .promo-img {
            height: 220px;
            object-fit: cover;
        }

        .promo-body {
            padding: 20px;
            text-align: center;
        }

        .no-promos {
            text-align: center;
            color: #777;
            font-size: 1.1rem;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<!-- 🔹 NAVBAR -->
<?php include("navbar.php"); ?>

<!-- 🔹 CONTENIDO -->
<div class="container">
    <h1 class="text-center mb-5">Nuestras Promociones</h1>

    <div class="row g-4">

        <?php if ($promos && $promos->num_rows > 0): ?>
            <?php while ($p = $promos->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card promo-card shadow-sm">

                        <?php if (!empty($p['imagen'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($p['imagen']); ?>"
                                 class="promo-img w-100"
                                 alt="<?php echo htmlspecialchars($p['titulo']); ?>">
                        <?php endif; ?>

                        <div class="promo-body">
                            <h5><?php echo htmlspecialchars($p['titulo']); ?></h5>
                            <p><?php echo nl2br(htmlspecialchars($p['descripcion'])); ?></p>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-promos">No hay promociones disponibles por el momento.</p>
        <?php endif; ?>

    </div>
</div>

<!-- 🔹 FOOTER -->
<?php include("footer.php"); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
