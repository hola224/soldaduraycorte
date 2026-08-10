<?php
/* Sitemap dinámico: incluye la landing y todos los artículos del blog
   automáticamente. Se sirve como /sitemap.xml vía rewrite en .htaccess. */
$cfg = require __DIR__ . '/config.php';
$base = rtrim($cfg['site']['url'], '/');
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $base ?>/</loc><priority>1.0</priority></url>
  <url><loc><?= $base ?>/blog/</loc><priority>0.6</priority></url>
<?php foreach (glob(__DIR__ . '/blog/posts/*.php') as $f):
  $p = require $f; $slug = basename($f, '.php'); ?>
  <url>
    <loc><?= $base ?>/blog/<?= $slug ?></loc>
    <lastmod><?= $p['modified'] ?? $p['date'] ?></lastmod>
    <priority>0.7</priority>
  </url>
<?php endforeach; ?>
</urlset>
