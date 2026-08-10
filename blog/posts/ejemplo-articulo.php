<?php
/**
 * Artículo del blog. El nombre del archivo ES el slug de la URL:
 *   ejemplo-articulo.php → /blog/ejemplo-articulo
 * Slug: minúsculas, guiones, con la keyword del artículo.
 *
 * 'content' es HTML. Reglas SEO (ver references/seo-content.md):
 * - h2/h3 con variantes de la keyword; párrafos cortos.
 * - 1–3 links internos (a la landing y a otros artículos) con anchor descriptivo.
 * - 1–2 links salientes a fuentes de autoridad (estudios, organismos, docs oficiales).
 * - Cierre con CTA hacia la landing (se agrega solo, ver post.php).
 */
return [
  'title'       => 'Título del artículo con la keyword principal (≤60 caracteres)',
  'description' => 'Meta description del artículo, 140–160 caracteres, con keyword y motivo para hacer clic.',
  'date'        => '2026-08-10',           // fecha de publicación (YYYY-MM-DD)
  'modified'    => '2026-08-10',           // actualizar al editar: Google premia frescura real
  'author'      => 'Nombre del autor',     // persona real = E-E-A-T
  'image'       => '/assets/img/blog/ejemplo.webp',  // 1200x630, también usada como OG
  'keywords'    => ['keyword principal', 'keyword secundaria'],
  'content'     => <<<HTML
<p>Párrafo de apertura: responde la intención de búsqueda en las primeras dos líneas.
Luego desarrolla. Un lector (y Google) debe saber de inmediato si este artículo le sirve.</p>

<h2>Primer subtema con variante de la keyword</h2>
<p>Desarrollo del punto. Párrafos de 2–4 líneas. Listas cuando enumeres.
Enlaza a la <a href="/">página principal</a> cuando menciones el producto o servicio,
con un anchor descriptivo, no un "haz clic aquí".</p>

<h2>Segundo subtema</h2>
<p>Cita fuentes externas de autoridad cuando des datos:
<a href="https://ejemplo-fuente-autoridad.org/estudio" target="_blank" rel="noopener">según este estudio</a>.
Los enlaces salientes a buenas fuentes son una señal de calidad, no una fuga.</p>

<h2>Conclusión</h2>
<p>Resumen accionable en 2–3 líneas. El CTA hacia la landing se inserta automáticamente después.</p>
HTML,
];
