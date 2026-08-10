<?php
/**
 * Handler de leads: valida → email → webhook → Meta CAPI → responde JSON.
 * El navegador dispara fbq('Lead') con el mismo event_id → Meta deduplica.
 */
header('Content-Type: application/json; charset=utf-8');
$cfg = require dirname(__DIR__) . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  http_response_code(405); echo json_encode(['ok' => false, 'error' => 'method']); exit;
}

/* Honeypot: los bots lo rellenan, los humanos no lo ven */
if (!empty($_POST['empresa_web'])) { echo json_encode(['ok' => true]); exit; }

$nombre   = trim(strip_tags($_POST['nombre'] ?? ''));
$telefono = trim(strip_tags($_POST['telefono'] ?? ''));
$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$mensaje  = trim(strip_tags($_POST['mensaje'] ?? ''));
$eventId  = preg_replace('/[^a-f0-9]/i', '', $_POST['event_id'] ?? '');
$utm      = json_decode($_POST['utm'] ?? '{}', true) ?: [];

if ($nombre === '' || $telefono === '' || !$email) {
  http_response_code(422); echo json_encode(['ok' => false, 'error' => 'Campos incompletos']); exit;
}

$lead = [
  'nombre'   => $nombre,
  'telefono' => $telefono,
  'email'    => $email,
  'mensaje'  => $mensaje,
  'origen'   => $cfg['site']['name'],
  'url'      => $cfg['site']['url'],
  'utm'      => $utm,
  'fecha'    => date('Y-m-d H:i:s'),
  'ip'       => $_SERVER['REMOTE_ADDR'] ?? '',
];

/* ---------- 1. Email ---------- */
$L = $cfg['leads'];
if (!empty($L['mail_to'])) {
  $body = "Nuevo lead desde {$cfg['site']['name']}\n\n"
        . "Nombre: $nombre\nTeléfono: $telefono\nEmail: $email\n"
        . ($mensaje ? "Mensaje: $mensaje\n" : '')
        . (!empty($utm) ? "\nOrigen campaña: " . json_encode($utm, JSON_UNESCAPED_SLASHES) . "\n" : '')
        . "\nFecha: {$lead['fecha']}";
  $headers = "From: {$cfg['site']['name']} <{$L['mail_from']}>\r\n"
           . "Reply-To: $email\r\n"
           . "Content-Type: text/plain; charset=UTF-8\r\n";
  @mail($L['mail_to'], $L['mail_subject'], $body, $headers);
}

/* ---------- 2. Webhook (Sheets / Make / Zapier / CRM) ---------- */
if (!empty($L['webhook_url'])) {
  $ch = curl_init($L['webhook_url']);
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($lead, JSON_UNESCAPED_UNICODE),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,
  ]);
  curl_exec($ch);
  curl_close($ch);
}

/* ---------- 3. Meta Conversions API (server-side, dedup por event_id) ---------- */
$T = $cfg['tracking'];
if (!empty($T['meta_pixel_id']) && !empty($T['meta_capi_token'])) {
  $payload = [
    'data' => [[
      'event_name'  => 'Lead',
      'event_time'  => time(),
      'event_id'    => $eventId ?: bin2hex(random_bytes(8)),
      'action_source' => 'website',
      'event_source_url' => $cfg['site']['url'],
      'user_data' => [
        'em' => [hash('sha256', strtolower($email))],
        'ph' => [hash('sha256', preg_replace('/\D/', '', $telefono))],
        'client_ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'fbc' => !empty($utm['fbclid']) ? 'fb.1.' . time() . '000.' . $utm['fbclid'] : null,
      ],
    ]],
  ];
  if (!empty($T['meta_test_code'])) $payload['test_event_code'] = $T['meta_test_code'];

  $url = "https://graph.facebook.com/v21.0/{$T['meta_pixel_id']}/events?access_token={$T['meta_capi_token']}";
  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5,
  ]);
  curl_exec($ch);
  curl_close($ch);
}

echo json_encode(['ok' => true, 'redirect' => $L['thanks_url']]);
