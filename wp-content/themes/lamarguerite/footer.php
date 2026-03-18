<?php
/**
 * Footer
 */
?>

<footer class="site-footer" id="siteFooter">
  <div class="site-footer__inner">

    <!-- Logo + Horaires -->
    <div class="site-footer__top">
      <a class="site-footer__logo" href="<?= esc_url(home_url('/')); ?>" aria-label="Retour à l'accueil">
        <img
          src="<?= esc_url(get_theme_file_uri('assets/images/logo.png')); ?>"
          alt="La Marguerite"
          loading="lazy">
      </a>

      <p class="site-footer__hours">
        Ouvert tous les jours<br>
        <strong>8h30 - 22h</strong>
      </p>
    </div>

    <div class="site-footer__line" aria-hidden="true"></div>

    <!-- Adresse -->
    <div class="site-footer__block">
      <div class="site-footer__icon" aria-hidden="true">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
          <path d="M12 22s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" stroke="currentColor" stroke-width="2" />
          <path d="M12 11.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" stroke="currentColor" stroke-width="2" />
        </svg>
      </div>

      <p class="site-footer__label">Adresse</p>

      <p class="site-footer__text">
        La Marguerite<br>
        44 Pl. de la Libération, 38250 Villard-de-Lans
      </p>

      <a class="site-footer__link"
         href="https://www.google.com/maps?q=La+Marguerite+Villard-de-Lans"
         target="_blank" rel="noopener">
        Voir sur Google Maps
      </a>
    </div>

    <div class="site-footer__line" aria-hidden="true"></div>

    <!-- Contact -->
    <div class="site-footer__block">
      <div class="site-footer__icon" aria-hidden="true">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
          <path d="M21 12a8 8 0 0 1-8 8H6l-3 3v-6a8 8 0 1 1 18-5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
        </svg>
      </div>

      <p class="site-footer__label">Contact</p>

      <!-- Tel : cliquable mobile only -->
      <a class="site-footer__link site-footer__phone site-footer__phone--mobile"
         href="tel:+33661246520">
        04 76 95 15 24
      </a>

      <!-- Tel : texte desktop -->
      <p class="site-footer__text site-footer__phone site-footer__phone--desktop" aria-hidden="true">
        04 76 95 15 24
      </p>

      <div class="site-footer__socials">
        <a class="site-footer__social" href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Facebook">Facebook</a>
        <span aria-hidden="true">·</span>
        <a class="site-footer__social" href="https://www.instagram.com/restaurant_la_marguerite/" target="_blank" rel="noopener" aria-label="Instagram">Instagram</a>
      </div>
    </div>

    <div class="site-footer__line" aria-hidden="true"></div>

    <!-- Bottom -->
    <div class="site-footer__bottom">
      <p class="site-footer__small">
        © <?= date('Y'); ?> La Marguerite ·
        <a class="site-footer__legal" href="<?= esc_url(home_url('/mentions-legales')); ?>">Mentions légales</a>
        ·
        <a class="site-footer__legal" href="<?= esc_url(home_url('/politique-de-confidentialite')); ?>">Politique de confidentialité</a>
      </p>

      <p class="site-footer__small">
        Design & développement : <a class="site-footer__legal" href="www.jcdevandcode.fr" target="_blank" rel="noopener">JC DEV & CODE</a>
      </p>

      <!-- Back to top : dans le footer (en DOM), mais flottant via CSS -->
      <button class="site-footer__toTop" id="backToTop" type="button" aria-label="Retour en haut">
        <svg class="site-footer__toTop-icon" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M6 15L12 9L18 15" />
        </svg>
      </button>
    </div>

  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>