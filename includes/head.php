<?php /* <head> completo: SEO + paleta inyectada + performance. Recibe $cfg.
Páginas internas (blog) pueden definir antes del include:
  $pageTitle, $pageDesc, $pageOgImage, $pageSchema (array JSON-LD extra), $pageNoindex */
$s = $cfg['site']; $t = $cfg['tracking']; $b = $cfg['business'];
$canonical = rtrim($s['url'], '/') . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$_title = $pageTitle ?? $s['title'];
$_desc  = $pageDesc  ?? $s['description'];
$_og    = $pageOgImage ?? $s['og_image'];
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($_title) ?></title>
<meta name="description" content="<?= htmlspecialchars($_desc) ?>">
<?php if (!empty($pageNoindex) || !empty($s['noindex'])): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
<link rel="icon" href="<?= $s['favicon'] ?>">

<!-- Open Graph / redes -->
<meta property="og:type" content="<?= isset($pageSchema) && ($pageSchema['@type'] ?? '') === 'BlogPosting' ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= htmlspecialchars($_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($_desc) ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
<meta property="og:image" content="<?= rtrim($s['url'],'/') . $_og ?>">
<meta property="og:locale" content="<?= $s['locale'] ?>">
<meta name="twitter:card" content="summary_large_image">

<!-- Fuentes: preconnect + una sola hoja -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="<?= $cfg['fonts']['google'] ?>">

<!-- CSS del sistema -->
<link rel="stylesheet" href="/assets/css/tokens.css">
<link rel="stylesheet" href="/assets/css/base.css">
<link rel="stylesheet" href="/assets/css/custom.css">

<!-- Paleta del nicho: sobreescribe tokens sin tocar CSS -->
<style>
:root {
<?php foreach ($cfg['palette'] as $var => $val): ?>
  <?= $var ?>: <?= $val ?>;
<?php endforeach; ?>
<?php if (!empty($cfg['fonts']['display_family'])): ?>
  --font-display: <?= $cfg['fonts']['display_family'] ?>;
<?php endif; ?>
}
</style>

<!-- Schema.org -->
<script type="application/ld+json">
<?php
$schema = [
  '@context' => 'https://schema.org',
  '@type'    => $s['schema_type'],
  'name'     => $s['name'],
  'url'      => $s['url'],
  'image'    => rtrim($s['url'],'/') . $s['og_image'],
  'description' => $s['description'],
];
if ($s['schema_type'] === 'LocalBusiness') {
  $schema['telephone'] = $b['phone'];
  $schema['address']   = $b['address'];
} elseif ($s['schema_type'] === 'Product' && !empty($b['price'])) {
  $schema['offers'] = [
    '@type' => 'Offer',
    'price' => $b['price'],
    'priceCurrency' => $b['currency'],
    'availability' => 'https://schema.org/InStock',
  ];
}
echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
</script>
<?php if (!empty($pageSchema)): ?>
<script type="application/ld+json">
<?= json_encode($pageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php endif; ?>

<?php include __DIR__ . '/analytics.php'; ?>
