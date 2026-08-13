<?php
/**
 * ============================================================
 * CONFIG CENTRAL — Única fuente de verdad de la landing.
 * Para lanzar una landing nueva: editar SOLO este archivo
 * (y el contenido de las secciones en /includes/sections).
 * ============================================================
 */

return [

  /* ---------- Identidad ---------- */
  'site' => [
    'name'        => 'AndesQuad',                     // PROPUESTA — confirmar nombre de marca
    'url'         => 'https://cuadrimotos.soldaduraycorte.cl', // PREVIEW — mover al dominio definitivo al lanzar
    /* Vista previa: emite <meta name="robots" content="noindex"> en TODAS las páginas.
       Poner en false SOLO cuando el sitio esté en su dominio final y con datos reales. */
    'noindex'     => true,
    'title'       => 'Cuadrimotos 4x4 importación directa desde China | AndesQuad',
    'description' => 'Compra tu cuadrimoto 4x4 hasta 40% más barata con importación directa de fábrica. Garantía de motor, repuestos y factura en Chile. Cotiza por WhatsApp.',
    'lang'        => 'es',
    'locale'      => 'es_CL',
    'og_image'    => '/assets/img/og.jpg',            // 1200x630
    'logo'        => '/assets/img/logo.svg',
    'favicon'     => '/assets/img/favicon.svg',
    'schema_type' => 'Product',
  ],

  /* ---------- Paleta Motorsport (aprobada del artefacto de 5 alternativas) ----------
     CTA accent sobre on-accent: contraste 6.7:1 (AA). Accent SOLO en CTAs y badges. */
  'palette' => [
    '--c-primary'      => '#1B1E23',
    '--c-primary-dark' => '#101216',
    '--c-accent'       => '#FF6A13',
    '--c-accent-dark'  => '#DD5606',
    '--c-surface'      => '#F1F3F6',
    '--c-on-accent'    => '#1A0E02',
  ],

  /* ---------- Fuentes (Google Fonts, solo pesos usados) ---------- */
  'fonts' => [
    'google' => 'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;600;700;800&display=swap',
    'display_family' => "'Barlow Condensed', 'Arial Narrow', sans-serif",
  ],

  /* ---------- Medición (PENDIENTE — cuentas por crear; el sitio funciona sin IDs) ---------- */
  'tracking' => [
    'ga4_id'          => '',   // G-XXXXXXXXXX
    'gads_id'         => '',   // AW-XXXXXXXXX
    'meta_pixel_id'   => '',
    'meta_capi_token' => '',
    'meta_test_code'  => '',
  ],

  /* ---------- Captura de leads ---------- */
  'leads' => [
    'mail_to'      => 'hola@esteticalumiere.cl',      // PENDIENTE — correo de ventas definitivo
    'mail_from'    => 'no-reply@soldaduraycorte.cl',  // PENDIENTE — debe ser del dominio que envía, o cae en spam
    'mail_subject' => 'Nuevo lead — Cuadrimotos AndesQuad',
    'webhook_url'  => '',
    'whatsapp'     => '56900000000',                  // PENDIENTE — número real de ventas
    'whatsapp_msg' => 'Hola, vi la página de AndesQuad y quiero cotizar una cuadrimoto',
    'thanks_url'   => '/gracias.php',
  ],

  /* ---------- Negocio (para Schema.org) ---------- */
  'business' => [
    'phone'   => '+56 9 0000 0000',                   // PENDIENTE
    'address' => 'Santiago, Chile',                   // PENDIENTE — ciudad base / bodega
    'price'   => '1290000',                           // "desde" — modelo más económico
    'currency'=> 'CLP',
  ],
];
