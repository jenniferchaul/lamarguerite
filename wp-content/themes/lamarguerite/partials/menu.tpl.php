<?php
$pdf_plats = get_option('lamarguerite_pdf_plats');
$pdf_boissons = get_option('lamarguerite_pdf_boissons');

// fallback si aucun PDF ajouté dans l'admin
$pdf_plats = $pdf_plats ?: get_theme_file_uri('assets/pdf/carte-plats.pdf');
$pdf_boissons = $pdf_boissons ?: get_theme_file_uri('assets/pdf/carte-boissons.pdf');
?>

<section class="menu-teaser" id="menus">
  <div class="menu-teaser__container">

    <header class="menu-teaser__head">
      <h2 class="section-title section-title--center section-title--small">
        <img 
          src="<?= esc_url(get_theme_file_uri('assets/images/marguerite-sourire.png')); ?>" 
          alt="" 
          class="section-title__icon"
          aria-hidden="true">
        Notre carte
      </h2>

      <p class="menu-teaser__intro">
        Des plats gourmands et une sélection de boissons pour accompagner chaque moment.
      </p>
    </header>

    <div class="menu-teaser__grid">

      <!-- CARD PLATS -->
      <article class="menu-card menu-card--plats">
        <div class="menu-card__media">
          <img
            class="menu-card__img"
            src="<?= esc_url(get_theme_file_uri('assets/images/burger.webp')); ?>"
            alt="Exemple de plats à La Marguerite"
            loading="lazy"
          >
          <span class="menu-card__bar" aria-hidden="true"></span>
        </div>

        <div class="menu-card__body">
          <span class="menu-card__tag">Plats</span>

          <h3 class="menu-card__title">Découvrez le menu</h3>

          <p class="menu-card__text">
            Des assiettes généreuses  et des suggestions selon la saison.
          </p>

          <a 
            class="btn-punch"
            href="<?= esc_url($pdf_plats); ?>"
            target="_blank"
            rel="noopener"
          >
            Le menu 
            <span class="btn-punch__arrow" aria-hidden="true">›</span>
          </a>
        </div>
      </article>

      <!-- CARD BOISSONS -->
      <article class="menu-card menu-card--boissons">
        <div class="menu-card__media">
          <img
            class="menu-card__img"
            src="<?= esc_url(get_theme_file_uri('assets/images/bière1.png')); ?>"
            alt="Exemple de boissons à La Marguerite"
            loading="lazy"
          >
          <span class="menu-card__bar" aria-hidden="true"></span>
        </div>

        <div class="menu-card__body">
          <span class="menu-card__tag">Boissons</span>

          <h3 class="menu-card__title">Découvrez les boissons</h3>

          <p class="menu-card__text">
            Vins, bières, softs… de quoi accompagner le repas (ou juste l’apéro).
          </p>

          <a 
            class="btn-punch"
            href="<?= esc_url($pdf_boissons); ?>"
            target="_blank"
            rel="noopener"
          >
            Les boissons 
            <span class="btn-punch__arrow" aria-hidden="true">›</span>
          </a>
        </div>
      </article>

    </div>
  </div>
</section>

<div class="section-divider" aria-hidden="true">
  <span class="section-divider__line"></span>

  <img
    class="section-divider__logo"
    src="<?= esc_url(get_theme_file_uri('assets/images/vachette.png')); ?>"
    alt=""
    aria-hidden="true"
    loading="lazy"
  >

  <span class="section-divider__line"></span>
</div>