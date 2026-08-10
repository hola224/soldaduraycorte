<?php
/* Landing ensamblada por secciones. El orden ES la estrategia de conversión:
   promesa → beneficios → prueba social → oferta → objeciones (FAQ) → captura → cierre. */
$cfg = require __DIR__ . '/config.php';
$waLink = 'https://wa.me/' . $cfg['leads']['whatsapp']
        . '?text=' . rawurlencode($cfg['leads']['whatsapp_msg']);
?>
<!DOCTYPE html>
<html lang="<?= $cfg['site']['lang'] ?>">
<head>
<?php include __DIR__ . '/includes/head.php'; ?>
</head>
<body>

<?php include __DIR__ . '/includes/sections/header.php'; ?>
<?php include __DIR__ . '/includes/sections/hero.php'; ?>
<?php include __DIR__ . '/includes/sections/benefits.php'; ?>
<?php include __DIR__ . '/includes/sections/modelos.php'; ?>
<?php include __DIR__ . '/includes/sections/como-funciona.php'; ?>
<?php include __DIR__ . '/includes/sections/social-proof.php'; ?>
<?php include __DIR__ . '/includes/sections/offer.php'; ?>
<?php include __DIR__ . '/includes/sections/faq.php'; ?>
<?php include __DIR__ . '/includes/sections/lead-form.php'; ?>
<?php include __DIR__ . '/includes/sections/cta-final.php'; ?>
<?php include __DIR__ . '/includes/sections/footer.php'; ?>

<script src="/assets/js/main.js" defer></script>
</body>
</html>
