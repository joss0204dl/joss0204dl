<?php
session_start();

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    die("Carrito vacío");
}

$telefono = "52 1 55 6063 9781"; // <<— CAMBIA AQUÍ el número del restaurante

// ================================
// GENERAR MENSAJE DEL PEDIDO
// ================================
$mensaje = "🧾 *Nueva orden del restaurante*\n\n";

$total = 0;

foreach ($_SESSION['carrito'] as $item) {

    $subtotal = $item['precio'] * $item['cantidad'];
    $total += $subtotal;

    $mensaje .= "🍽 *Producto:* " . $item['nombre'] . "\n";
    $mensaje .= "📂 *Categoría:* " . $item['categoria'] . "\n";

    if (!empty($item['ingrediente'])) {
        $mensaje .= "🥗 *Ingrediente:* " . $item['ingrediente'] . "\n";
    }

    $mensaje .= "🔢 *Cantidad:* " . $item['cantidad'] . "\n";
    $mensaje .= "💲 *Precio:* $" . number_format($item['precio'], 2) . "\n";
  
}

$mensaje .= "===========================\n";
$mensaje .= "💰 *TOTAL A PAGAR:* $" . number_format($total, 2) . "\n";
$mensaje .= "===========================\n\n";

// Tipo de entrega
$entrega = $_POST['entrega'] ?? "local";

if ($entrega === "domicilio") {
    $mensaje .= "🚚 *Entrega a domicilio*\n";
    $mensaje .= "👤 Nombre: " . ($_POST['nom'] ?? "") . "\n";
    $mensaje .= "🏠 Calle: " . ($_POST['calle'] ?? "") . " #" . ($_POST['numero'] ?? "") . "\n";
    $mensaje .= "🏘 Colonia: " . ($_POST['colonia'] ?? "") . "\n";
    $mensaje .= "📝 Referencias: " . ($_POST['referencias'] ?? "") . "\n\n";
} else {
    $mensaje .= "🏁 *Entrega en restaurante*\n\n";
}

$mensaje .= "Gracias por su pedido 🙌";

// Codificar mensaje para URL
$mensajeURL = urlencode($mensaje);

?>

<script>
// ================================
// AUTO-DETECCIÓN DE DISPOSITIVO
// ================================
document.addEventListener("DOMContentLoaded", function() {

    const phone = "<?php echo $telefono; ?>";
    const msg   = "<?php echo $mensajeURL; ?>";

    // Detectar si es móvil
    const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

    let url = "";

    if (isMobile) {
        // 📱 WhatsApp móvil
        url = "https://wa.me/" + phone + "?text=" + msg;
    } else {
        // 💻 Intentar abrir WhatsApp Desktop
        url = "whatsapp://send?phone=" + phone + "&text=" + msg;

        // ⛑ Respaldo: WhatsApp Web si falla
        setTimeout(() => {
            window.location.href = "https://web.whatsapp.com/send?phone=" + phone + "&text=" + msg;
        }, 1200);
    }

    // Abrir WhatsApp según el dispositivo
    window.location.href = url;

});
</script>

<h3 style="text-align:center; margin-top:50px;">
    Enviando pedido a WhatsApp...
</h3>
