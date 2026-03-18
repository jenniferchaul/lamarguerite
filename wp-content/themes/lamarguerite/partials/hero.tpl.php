<section class="hero" id="hero">
  <div class="container hero__container">

    <div class="hero__content">
      <p class="hero__kicker">Bar & Restaurant à Villard-de-Lans</p>

      <h1 class="hero__brand">La Marguerite</h1>

      <h2 class="hero__title">
        Cuisine généreuse & <span class="hero__title-accent">ambiance conviviale</span>
      </h2>

      <p class="hero__text">
        Découvrez nos menus, nos spécialités et toutes les infos pratiques.
      </p>

      <div class="hero__cta">
        <a class="btn btn--primary" href="<?= esc_url(home_url('/contact')); ?>">Contact</a>
        <a class="btn btn--ghost" href="<?= esc_url(home_url('/menus')); ?>">Menus</a>
      </div>
    </div>

    <div class="hero__media" aria-hidden="true">
      <img
        class="hero__img"
        src="<?= esc_url(get_theme_file_uri('assets/images/burger.webp')); ?>"
        alt=""
        loading="eager"
        decoding="async"
      >
    </div>

  </div>
</section>