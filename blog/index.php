<?php
/* Listado del blog: escanea /blog/posts y ordena por fecha desc. Cero base de datos. */
$cfg = require dirname(__DIR__) . '/config.php';
$waLink = 'https://wa.me/' . $cfg['leads']['whatsapp']
        . '?text=' . rawurlencode($cfg['leads']['whatsapp_msg']);

$posts = [];
foreach (glob(__DIR__ . '/posts/*.php') as $file) {
  $p = require $file;
  $p['slug'] = basename($file, '.php');
  $posts[] = $p;
}
usort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));

$pageTitle = 'Blog | ' . $cfg['site']['name'];
$pageDesc  = 'Artículos y guías de ' . $cfg['site']['name'] . '. ' . $cfg['site']['description'];
?>
<!DOCTYPE html>
<html lang="<?= $cfg['site']['lang'] ?>">
<head>
<?php include dirname(__DIR__) . '/includes/head.php'; ?>
</head>
<body>
<?php include dirname(__DIR__) . '/includes/sections/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="section__head">
      <span class="kicker">Blog</span>
      <h2>Guías y artículos</h2>
    </div>
    <div class="grid grid--3">
      <?php foreach ($posts as $p): ?>
      <article class="card">
        <a href="/blog/<?= $p['slug'] ?>">
          <img src="<?= $p['image'] ?>" alt="" width="600" height="315" loading="lazy" style="border-radius: var(--radius-sm);">
        </a>
        <h3><a href="/blog/<?= $p['slug'] ?>" style="text-decoration:none; color:inherit"><?= htmlspecialchars($p['title']) ?></a></h3>
        <p><?= htmlspecialchars($p['description']) ?></p>
        <small style="color:var(--c-text-soft)"><?= date('d-m-Y', strtotime($p['date'])) ?></small>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include dirname(__DIR__) . '/includes/sections/cta-final.php'; ?>
<?php include dirname(__DIR__) . '/includes/sections/footer.php'; ?>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
