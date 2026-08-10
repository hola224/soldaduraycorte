<?php
/* Renderizador de artículo: /blog/<slug> (rewrite en .htaccess).
   Emite BlogPosting + BreadcrumbList schema, artículos relacionados y CTA a la landing. */
$cfg = require dirname(__DIR__) . '/config.php';
$waLink = 'https://wa.me/' . $cfg['leads']['whatsapp']
        . '?text=' . rawurlencode($cfg['leads']['whatsapp_msg']);

$slug = preg_replace('/[^a-z0-9\-]/', '', $_GET['slug'] ?? '');
$file = __DIR__ . "/posts/$slug.php";
if ($slug === '' || !is_file($file)) {
  http_response_code(404);
  header('Location: /blog/'); exit;
}
$post = require $file;

$base = rtrim($cfg['site']['url'], '/');
$pageTitle   = $post['title'] . ' | ' . $cfg['site']['name'];
$pageDesc    = $post['description'];
$pageOgImage = $post['image'];
$pageSchema  = [
  '@context' => 'https://schema.org',
  '@type' => 'BlogPosting',
  'headline' => $post['title'],
  'description' => $post['description'],
  'image' => $base . $post['image'],
  'datePublished' => $post['date'],
  'dateModified' => $post['modified'] ?? $post['date'],
  'author' => ['@type' => 'Person', 'name' => $post['author']],
  'publisher' => ['@type' => 'Organization', 'name' => $cfg['site']['name'], 'logo' => ['@type' => 'ImageObject', 'url' => $base . $cfg['site']['logo']]],
  'mainEntityOfPage' => "$base/blog/$slug",
];

/* Relacionados: los 2 más recientes distintos del actual */
$related = [];
foreach (glob(__DIR__ . '/posts/*.php') as $f) {
  if (basename($f, '.php') === $slug) continue;
  $p = require $f; $p['slug'] = basename($f, '.php'); $related[] = $p;
}
usort($related, fn($a, $b) => strcmp($b['date'], $a['date']));
$related = array_slice($related, 0, 2);
?>
<!DOCTYPE html>
<html lang="<?= $cfg['site']['lang'] ?>">
<head>
<?php include dirname(__DIR__) . '/includes/head.php'; ?>
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'BreadcrumbList',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $base . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $base . '/blog/'],
    ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title']],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
</head>
<body>
<?php include dirname(__DIR__) . '/includes/sections/header.php'; ?>

<article class="section">
  <div class="container container--narrow stack">
    <nav aria-label="breadcrumb" style="font-size: var(--fs-400); color: var(--c-text-soft)">
      <a href="/">Inicio</a> › <a href="/blog/">Blog</a> › <?= htmlspecialchars($post['title']) ?>
    </nav>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <p style="color:var(--c-text-soft); font-size:var(--fs-400)">
      Por <?= htmlspecialchars($post['author']) ?> · <?= date('d-m-Y', strtotime($post['date'])) ?>
    </p>
    <img src="<?= $post['image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>" width="1200" height="630" style="border-radius: var(--radius-md)">
    <div class="stack" style="--stack-gap: var(--sp-4)">
      <?= $post['content'] ?>
    </div>
  </div>
</article>

<?php if ($related): ?>
<section class="section section--surface">
  <div class="container">
    <div class="section__head"><h2>Sigue leyendo</h2></div>
    <div class="grid grid--2">
      <?php foreach ($related as $r): ?>
      <article class="card">
        <h3><a href="/blog/<?= $r['slug'] ?>" style="text-decoration:none; color:inherit"><?= htmlspecialchars($r['title']) ?></a></h3>
        <p><?= htmlspecialchars($r['description']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include dirname(__DIR__) . '/includes/sections/cta-final.php'; ?>
<?php include dirname(__DIR__) . '/includes/sections/footer.php'; ?>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
