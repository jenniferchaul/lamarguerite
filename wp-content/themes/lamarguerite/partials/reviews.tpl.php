<section class="reviews" id="reviews">
  <div class="reviews__container">

    <header class="reviews__head">
      <h2 class="section-title">
        <img
          src="<?= esc_url(get_theme_file_uri('assets/images/marguerite-sourire.png')); ?>"
          alt=""
          class="section-title__icon"
          aria-hidden="true">
        Ils se régalent
      </h2>

      <h3 class="reviews__headline">Vous en parlez mieux que nous</h3>

      <div class="reviews__rating" aria-label="Note Google">
        <span class="reviews__rating-brand" aria-hidden="true">Google</span>

        <div class="reviews__rating-row">
          <span class="reviews__rating-score">5.0</span>

          <span class="reviews__stars" aria-hidden="true">
            ★★★★★
          </span>
        </div>

        <a class="reviews__rating-link" href="#" target="_blank" rel="noopener">
          Basé sur 422 avis
        </a>
      </div>
    </header>

    <div class="reviews__slider" aria-label="Avis clients">
      <div class="reviews__track">

        <!-- CARD 1 -->
        <article class="review-card" id="review-1">
          <div class="review-card__top">
            <div class="review-card__who">
              <img 
                class="review-card__avatar" 
                src="https://picsum.photos/seed/chloe/80" 
                alt="Photo profil client">
              
              <div class="review-card__meta">
                <p class="review-card__name">Chloé Frt</p>
                <p class="review-card__date">il y a 2 semaines</p>
              </div>
            </div>

            <span class="review-card__g" aria-hidden="true">G</span>
          </div>

          <div class="review-card__stars" aria-hidden="true">★★★★★</div>

          <p class="review-card__text">
            Quel régal ! Merci à eux pour ces bon plats. Un accueil très chaleureux, ils sont à l’écoute, hyper dynamique ! 
            Chose appréciable : nous avons eu le temps de boire notre apéritif. nous avons apprécié notre moment sans que 
            notre plat arrive trop vite. Une très bonne adresse sur Villard ! Et je valide complètement la deco autour de Marguerite !
          </p>
        </article>

        <!-- CARD 2 -->
        <article class="review-card" id="review-2">
          <div class="review-card__top">
            <div class="review-card__who">
              <img 
                class="review-card__avatar" 
                src="https://picsum.photos/seed/sylvie/80" 
                alt="Photo profil client">

              <div class="review-card__meta">
                <p class="review-card__name">Sylvie Bardy</p>
                <p class="review-card__date">il y a 2 mois</p>
              </div>
            </div>

            <span class="review-card__g" aria-hidden="true">G</span>
          </div>

          <div class="review-card__stars" aria-hidden="true">★★★★★</div>

          <p class="review-card__text">
            Accueil chaleureux, les serveuses très agréables et professionnelles à l’écoute du client. 
            La cuisine à tomber parterre, du fait maison 👍 le restaurant était plein et on nous a trouvé 
            une table pour 7 personnes. Les enfants ont été servis rapidement ! Un grand bravo! 
            Une belle trouvaille nous reviendrons !
          </p>
        </article>

        <!-- CARD 3 -->
        <article class="review-card" id="review-3">
          <div class="review-card__top">
            <div class="review-card__who">
              <img 
                class="review-card__avatar" 
                src="https://picsum.photos/seed/manon/80" 
                alt="Photo profil client">

              <div class="review-card__meta">
                <p class="review-card__name">manon vb</p>
                <p class="review-card__date">il y a 5 mois</p>
              </div>
            </div>

            <span class="review-card__g" aria-hidden="true">G</span>
          </div>

          <div class="review-card__stars" aria-hidden="true">★★★★★</div>

          <p class="review-card__text">
            Super restaurant !
            On a pu y manger le 20 septembre le soir en extérieur ambiance super agréable. 
            Arrivés on a été accueillis par une serveuse sympathique et très souriante. 
            Pour ce qui est du repas on a été servis rapidement, c'était très bon et très copieux 
            (voir les photos des assiettes) et le prix tout à fait raisonnable ! 
            On vous recommande ne passez à côté !
          </p>
        </article>

      </div>

      <!-- DOTS -->
      <nav class="reviews__dots" aria-label="Navigation avis">
        <a class="reviews__dot is-active" href="#review-1" aria-label="Avis 1"></a>
        <a class="reviews__dot" href="#review-2" aria-label="Avis 2"></a>
        <a class="reviews__dot" href="#review-3" aria-label="Avis 3"></a>
      </nav>

    </div>

  </div>
</section>