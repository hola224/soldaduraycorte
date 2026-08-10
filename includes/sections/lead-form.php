<section class="section section--primary" id="contacto">
  <div class="container container--narrow">
    <div class="section__head">
      <span class="kicker">Cotización</span>
      <h2>¿Prefieres que te contactemos nosotros?</h2>
      <p>Déjanos tus datos y te escribimos hoy mismo con precios, stock y plazos.</p>
    </div>
    <form class="form card" id="lead-form" action="/api/lead.php" method="post" novalidate>
      <label>Nombre
        <input type="text" name="nombre" required autocomplete="name" placeholder="Tu nombre">
      </label>
      <label>Teléfono / WhatsApp
        <input type="tel" name="telefono" required autocomplete="tel" inputmode="tel" placeholder="+56 9 ...">
      </label>
      <label>Email
        <input type="email" name="email" required autocomplete="email" placeholder="tucorreo@email.com">
      </label>
      <input class="hp" type="text" name="empresa_web" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input type="hidden" name="event_id" value="">
      <input type="hidden" name="utm" value="">
      <button class="btn btn--primary" type="submit" data-track="form_submit">Quiero mi cotización</button>
      <small>Tus datos están protegidos. Solo los usamos para contactarte.</small>
    </form>
  </div>
</section>
