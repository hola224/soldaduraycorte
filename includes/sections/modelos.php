<?php
/* Catálogo data-driven: editar SOLO este array. Precios y cuota son PROPUESTA
   hasta confirmar con el importador. 'entrega' => 'inmediata' | 'encargo'. */
$modelos = [
  [
    'nombre'  => 'ATV 125 Junior',
    'entrega' => 'inmediata',
    'specs'   => ['Motor 125cc 4T · partida eléctrica', 'Transmisión automática', 'Para jóvenes y uso recreativo'],
    'precio_tienda' => 1690000,
    'precio' => 1290000,
    'img' => '/assets/img/modelo-125.webp',
    'alt' => 'Cuadrimoto ATV 125cc juvenil color grafito',
    'track' => 'wa_modelo_125',
  ],
  [
    'nombre'  => 'ATV 200 Utility',
    'entrega' => 'inmediata',
    'specs'   => ['Motor 200cc 4T · arranque eléctrico', 'Rack de carga delantero y trasero', 'Ideal campo, fundo y trabajo'],
    'precio_tienda' => 2290000,
    'precio' => 1790000,
    'img' => '/assets/img/modelo-200.webp',
    'alt' => 'Cuadrimoto ATV 200cc utilitaria con racks de carga',
    'track' => 'wa_modelo_200',
  ],
  [
    'nombre'  => 'ATV 250 4x4 Full',
    'entrega' => 'encargo',
    'specs'   => ['Motor 250cc 4T · tracción 4x4', 'Winche eléctrico y enganche', 'Para cerro, dunas y nieve'],
    'precio_tienda' => 3590000,
    'precio' => 2490000,
    'img' => '/assets/img/modelo-250.webp',
    'alt' => 'Cuadrimoto ATV 250cc 4x4 con winche, en terreno',
    'track' => 'wa_modelo_250',
  ],
];
$clp = fn($n) => '$' . number_format($n, 0, ',', '.');
$waModelo = fn($m) => 'https://wa.me/' . $cfg['leads']['whatsapp']
  . '?text=' . rawurlencode('Hola, quiero cotizar la ' . $m['nombre'] . ' que vi en la página');
?>
<section class="section" id="modelos">
  <div class="container">
    <div class="section__head">
      <span class="kicker">Modelos</span>
      <h2>Elige tu máquina, con el precio a la vista</h2>
      <p>Stock en Chile con entrega inmediata, o por encargo directo de fábrica si buscas la configuración exacta.</p>
    </div>
    <div class="grid grid--3">
      <?php foreach ($modelos as $m): ?>
      <article class="card model">
        <img src="<?= $m['img'] ?>" alt="<?= htmlspecialchars($m['alt']) ?>" width="640" height="480" loading="lazy">
        <span class="model__tag<?= $m['entrega'] === 'encargo' ? ' model__tag--encargo' : '' ?>">
          <?= $m['entrega'] === 'inmediata' ? 'Entrega inmediata' : 'Por encargo · 45–60 días' ?>
        </span>
        <h3><?= htmlspecialchars($m['nombre']) ?></h3>
        <ul class="model__specs">
          <?php foreach ($m['specs'] as $s): ?><li><?= htmlspecialchars($s) ?></li><?php endforeach; ?>
        </ul>
        <p class="price"><s><?= $clp($m['precio_tienda']) ?></s> <?= $clp($m['precio']) ?></p>
        <p class="model__pago">Opciones de pago y financiamiento por WhatsApp</p>
        <a class="btn btn--primary" href="<?= $waModelo($m) ?>" target="_blank" rel="noopener" data-track="<?= $m['track'] ?>">Cotizar este modelo</a>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="model__note">Precios referenciales de venta en Chile con impuestos incluidos. El precio tachado corresponde al valor promedio de un modelo equivalente en tienda establecida.</p>
  </div>
</section>
