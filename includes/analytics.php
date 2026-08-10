<?php /* GA4 + Google Ads + Meta Pixel. Solo se emite lo que tenga ID en config.
El event_id compartido permite deduplicar Pixel (navegador) vs CAPI (servidor). */
$t = $cfg['tracking'];
$eventId = bin2hex(random_bytes(8)); // se reutiliza en el form para dedup CAPI
?>
<?php if (!empty($t['ga4_id'])): ?>
<!-- GA4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= $t['ga4_id'] ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?= $t['ga4_id'] ?>');
<?php if (!empty($t['gads_id'])): ?>gtag('config', '<?= $t['gads_id'] ?>');<?php endif; ?>
</script>
<?php endif; ?>

<?php if (!empty($t['meta_pixel_id'])): ?>
<!-- Meta Pixel -->
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?= $t['meta_pixel_id'] ?>');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=<?= $t['meta_pixel_id'] ?>&ev=PageView&noscript=1"></noscript>
<?php endif; ?>

<script>
/* ID de evento para deduplicación Pixel/CAPI, disponible para el form */
window.LF_EVENT_ID = '<?= $eventId ?>';
</script>
