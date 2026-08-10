<?php
/* Página de gracias: destino tras el envío del formulario.
   Sirve como URL de conversión para Google Ads y como confirmación al usuario. */
$cfg = require __DIR__ . '/config.php';
$waLink = 'https://wa.me/' . $cfg['leads']['whatsapp']
        . '?text=' . rawurlencode($cfg['leads']['whatsapp_msg']);
?>
<!DOCTYPE html>
<html lang="<?= $cfg['site']['lang'] ?>">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
<meta name="robots" content="noindex">
</head>
<body>
<?php include __DIR__ . '/includes/sections/header.php'; ?>

<section class="section">
  <div class="container container--narrow cta-final">
    <h1>¡Gracias! Recibimos tus datos ✅</h1>
    <p>Te contactaremos dentro del día. Si prefieres, adelántate y escríbenos ahora mismo:</p>
    <a class="btn btn--whatsapp" href="<?= $waLink ?>" target="_blank" rel="noopener" data-track="wa_gracias">Hablar por WhatsApp</a>
  </div>
</section>

<?php include __DIR__ . '/includes/sections/footer.php'; ?>
<script src="/assets/js/main.js" defer></script>
<script>
/* Conversión medible en la página de gracias (para Google Ads por URL de destino) */
if (window.gtag) gtag('event', 'conversion_thanks_page');
</script>
</body>
</html>
