<footer class="site-footer">
  <div class="container">
    <div>
      <strong><?= htmlspecialchars($cfg['site']['name']) ?></strong> — Lista para el barro.<br>
      <?= htmlspecialchars($cfg['business']['address']) ?> · <?= htmlspecialchars($cfg['business']['phone']) ?>
    </div>
    <div>© <?= date('Y') ?> <?= htmlspecialchars($cfg['site']['name']) ?>. Todos los derechos reservados.</div>
  </div>
</footer>

<a class="wa-float" href="<?= $waLink ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp" data-track="wa_float">
  <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 3C9.4 3 4 8.4 4 15c0 2.1.6 4.2 1.6 6L4 29l8.2-1.5c1.2.5 2.5.7 3.8.7 6.6 0 12-5.4 12-12S22.6 3 16 3zm0 22c-1.2 0-2.4-.2-3.5-.7l-.6-.3-4.9.9 1-4.7-.3-.6C6.6 18.1 6 16.6 6 15 6 9.5 10.5 5 16 5s10 4.5 10 10-4.5 10-10 10zm5.5-7.4c-.3-.2-1.8-.9-2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.2-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.6-.1-.2-.7-1.7-1-2.3-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1.1 1-1.1 2.5s1.1 2.9 1.3 3.1c.2.2 2.2 3.4 5.4 4.7.8.3 1.3.5 1.8.7.8.2 1.5.2 2 .1.6-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.2-.3-.2-.6-.4z"/></svg>
</a>
