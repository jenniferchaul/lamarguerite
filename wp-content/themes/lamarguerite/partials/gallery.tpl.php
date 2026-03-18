<section class="gallery" id="galerie">
  <div class="gallery__container">

    <header class="gallery__head">
      <h2 class="section-title section-title--center section-title--small">
        <img
          src="<?= esc_url(get_theme_file_uri('assets/images/marguerite-sourire.png')); ?>"
          alt=""
          class="section-title__icon"
          aria-hidden="true">
        Galerie
      </h2>

      <p class="gallery__intro">
        Un aperçu de l’ambiance et des assiettes.
      </p>
    </header>

    <div class="gallery__row" aria-label="Photos du restaurant">
      <a class="gallery__item" href="<?= esc_url(get_theme_file_uri('assets/images/decor.webp')); ?>" target="_blank" rel="noopener">
        <img src="<?= esc_url(get_theme_file_uri('assets/images/decor.webp')); ?>" alt="Salle du restaurant La Marguerite" loading="lazy">
      </a>

      <a class="gallery__item" href="<?= esc_url(get_theme_file_uri('assets/images/os.webp')); ?>" target="_blank" rel="noopener">
        <img src="<?= esc_url(get_theme_file_uri('assets/images/os.webp')); ?>" alt="Plat La Marguerite" loading="lazy">
      </a>

      <a class="gallery__item" href="<?= esc_url(get_theme_file_uri('assets/images/café.png')); ?>" target="_blank" rel="noopener">
        <img src="<?= esc_url(get_theme_file_uri('assets/images/café.png')); ?>" alt="Ambiance La Marguerite" loading="lazy">
      </a>

      <a class="gallery__item" href="<?= esc_url(get_theme_file_uri('assets/images/équipe.png')); ?>" target="_blank" rel="noopener">
        <img src="<?= esc_url(get_theme_file_uri('assets/images/équipe.png')); ?>" alt="Boissons La Marguerite" loading="lazy">
      </a>
    </div>

  </div>
</section>