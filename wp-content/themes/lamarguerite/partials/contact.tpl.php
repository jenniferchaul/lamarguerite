<section class="contact-cta" id="contact">
  <div class="contact-cta__container">

    <h2 class="section-title section-title--center section-title--small">
      <img
        src="<?= esc_url(get_theme_file_uri('assets/images/marguerite-sourire.png')); ?>"
        alt=""
        class="section-title__icon"
        aria-hidden="true">
      Nous contacter
    </h2>

    <p class="contact-cta__lead">
      Une question ? Une réservation ? Contactez-nous !
    </p>

    <div class="contact-cta__panel">

      <a class="btn-punch btn-punch--full"
        href="<?= esc_url(home_url('/contact')); ?>">
        Nous écrire <span class="btn-punch__arrow" aria-hidden="true">›</span>
      </a>

      <!-- Tel : mobile only -->
      <a class="contact-cta__phone contact-cta__phone--mobile"
        href="tel:+33661246520"
        aria-label="Appeler La Marguerite">
        04 76 95 15 24 
      </a>

      <!-- Tel : desktop only -->
      <div class="contact-cta__phone contact-cta__phone--desktop" aria-hidden="true">
        04 76 95 15 24 
      </div>
    </div>
  </div>
</section>