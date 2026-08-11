/* ============================================================
   Tracking de conversión + envío de formulario.
   Todo elemento con data-track="nombre" dispara eventos GA4 + Pixel.
   ============================================================ */
(function () {
  'use strict';

  /* Header superpuesto al hero: gana fondo al hacer scroll */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    };
    document.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  function track(name, params) {
    if (window.gtag) gtag('event', name, params || {});
    if (window.fbq) {
      // Mapear nombres propios a eventos estándar de Meta cuando aplique
      if (name === 'generate_lead') fbq('track', 'Lead', {}, { eventID: window.LF_EVENT_ID });
      else if (name.indexOf('wa_') === 0) fbq('track', 'Contact');
      else fbq('trackCustom', name);
    }
  }

  /* Clicks medibles (CTAs, WhatsApp) */
  document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-track]');
    if (!el) return;
    var name = el.getAttribute('data-track');
    if (name.indexOf('wa_') === 0) track(name); // contacto WhatsApp = microconversión
    else if (name !== 'form_submit') track(name);
  });

  /* Capturar UTM para atribución del lead */
  var utm = {};
  ['utm_source','utm_medium','utm_campaign','utm_content','utm_term','fbclid','gclid'].forEach(function (k) {
    var v = new URLSearchParams(location.search).get(k);
    if (v) utm[k] = v;
  });

  /* Formulario: enviar por fetch, disparar Lead con eventID (dedup CAPI) y redirigir */
  var form = document.getElementById('lead-form');
  if (form) {
    var evInput = form.querySelector('[name="event_id"]');
    var utmInput = form.querySelector('[name="utm"]');
    if (evInput) evInput.value = window.LF_EVENT_ID || '';
    if (utmInput) utmInput.value = JSON.stringify(utm);

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('[type="submit"]');
      var btnLabel = btn.textContent;
      btn.disabled = true; btn.textContent = 'Enviando…';

      fetch(form.action, { method: 'POST', body: new FormData(form) })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (!res.ok) throw new Error(res.error || 'error');
          track('generate_lead', { method: 'form' });
          setTimeout(function () { location.href = res.redirect || '/gracias.php'; }, 300);
        })
        .catch(function () {
          btn.disabled = false; btn.textContent = btnLabel;
          alert('No pudimos enviar el formulario. Inténtalo de nuevo o escríbenos por WhatsApp.');
        });
    });
  }
})();
