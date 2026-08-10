<?php
/* FAQ data-driven: editar SOLO este array. El HTML y el schema FAQPage
   (rich results en Google) se generan solos y nunca quedan desincronizados.
   Cada pregunta es una objeción de compra real del rubro. */
$faqs = [
  [
    'q' => '¿Puedo andar en calle con una cuadrimoto?',
    'a' => 'Depende del uso. Para terreno privado (campo, fundo, dunas, cerro) no necesitas trámites y puedes usarla desde el día uno. Para circular por vía pública la ley chilena exige homologación, inscripción en el Registro de Vehículos Motorizados, patente y SOAP. Te asesoramos según el modelo y el uso que le vas a dar, antes de que compres — no después.',
  ],
  [
    'q' => '¿Qué papeles me entregan al comprar?',
    'a' => 'Factura de venta, manual del fabricante, la documentación de importación de tu unidad y la garantía por escrito. Todo en regla desde el primer día: somos una empresa establecida en Chile, no un revendedor informal.',
  ],
  [
    'q' => '¿Qué cubre la garantía?',
    'a' => 'La garantía cubre el motor y las fallas de fabricación, por escrito y con plazos claros que te entregamos junto a la factura. No cubre desgaste normal por uso (neumáticos, frenos, aceites) ni daños por mal uso. Cualquier tema se gestiona por el mismo WhatsApp donde compraste.',
  ],
  [
    'q' => '¿Y si después necesito repuestos?',
    'a' => 'Mantenemos stock de los repuestos de mayor rotación en Chile (filtros, pastillas, relaciones, plásticos) y traemos piezas específicas directo de fábrica en cada contenedor. Además te indicamos talleres que conocen estos modelos para las mantenciones.',
  ],
  [
    'q' => '¿Cuánto demora si la pido por encargo?',
    'a' => 'Entre 45 y 60 días desde la reserva: fabricación, control de calidad, navegación e internación. No es inmediato, pero vas viendo el avance: te enviamos fotos y video de tu unidad antes del embarque y seguimiento por WhatsApp en cada etapa.',
  ],
  [
    'q' => '¿Cómo sé que no es una estafa?',
    'a' => 'Toda la operación queda documentada: pago con factura a nombre de una empresa chilena, contrato de reserva con fechas, y evidencia de tu unidad (fotos y video) antes de que embarque. También puedes coordinar una visita para ver las unidades con entrega inmediata antes de decidir.',
  ],
  [
    'q' => '¿Qué formas de pago aceptan?',
    'a' => 'Transferencia bancaria con factura. Para las unidades con entrega inmediata puedes pagar al recibir; para las de encargo se reserva con un pie y el saldo contra entrega. Opciones de financiamiento: consúltalas por WhatsApp según el modelo.',
  ],
];
?>
<section class="section" id="faq">
  <div class="container container--narrow">
    <div class="section__head">
      <span class="kicker">Preguntas frecuentes</span>
      <h2>Las dudas reales, respondidas de frente</h2>
    </div>
    <div class="faq">
      <?php foreach ($faqs as $f): ?>
      <details>
        <summary><?= htmlspecialchars($f['q']) ?></summary>
        <div><p><?= htmlspecialchars($f['a']) ?></p></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => array_map(fn($f) => [
    '@type' => 'Question',
    'name' => $f['q'],
    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
  ], $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
