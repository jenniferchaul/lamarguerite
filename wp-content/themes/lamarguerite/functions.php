<?php

define('THEME_VERSION', '1.0.0');

add_action('after_setup_theme', 'lamarguerite_initializeTheme');

if (!function_exists('lamarguerite_initializeTheme')) {
  function lamarguerite_initializeTheme()
  {
    // Gestion automatique du <title>
    add_theme_support('title-tag');

    // Images mises en avant
    add_theme_support('post-thumbnails');
  }
}

add_action('wp_enqueue_scripts', 'lamarguerite_enqueue_assets');

function lamarguerite_enqueue_assets()
{
  // CSS principal
  wp_enqueue_style(
    'lamarguerite-styles',
    get_theme_file_uri('assets/css/style.css'),
    [],
    THEME_VERSION
  );

  // Google Fonts
  wp_enqueue_style(
    'lamarguerite-fonts',
    'https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700;800&display=swap',
    [],
    null
  );

  wp_enqueue_style(
    'font-awesome',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css',
    [],
    '5.15.4'
  );

  /**
   * AOS – Animate On Scroll
   */
  wp_enqueue_style(
    'aos-css',
    'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css',
    [],
    '2.3.4'
  );

  wp_enqueue_script(
    'aos-js',
    'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js',
    [],
    '2.3.4',
    true
  );

  wp_add_inline_script(
    'aos-js',
    "document.addEventListener('DOMContentLoaded', function () {
      if (typeof AOS !== 'undefined') {
        AOS.init({
          once: true,
          duration: 800,
          delay: 100,
          offset: 120,
          easing: 'ease-in-out',
        });
      }
    });"
  );

  // JS principal
  wp_enqueue_script(
    'lamarguerite-main',
    get_theme_file_uri('assets/js/main.js'),
    [],
    THEME_VERSION,
    true
  );
}

/* =========================================================
   ADMIN - Réglages → PDF Menus
   Permet au client d'uploader ses PDF sans toucher au code
   ========================================================= */

add_action('admin_menu', 'lamarguerite_add_pdf_menus_settings_page');
function lamarguerite_add_pdf_menus_settings_page()
{
  add_options_page(
    'PDF Menus',
    'PDF Menus',
    'manage_options',
    'pdf-menus-settings',
    'lamarguerite_render_pdf_menus_settings_page'
  );
}

add_action('admin_init', 'lamarguerite_register_pdf_menus_settings');
function lamarguerite_register_pdf_menus_settings()
{
  register_setting('lamarguerite_pdf_menus', 'lamarguerite_pdf_plats', [
    'type' => 'string',
    'sanitize_callback' => 'esc_url_raw',
    'default' => '',
  ]);

  register_setting('lamarguerite_pdf_menus', 'lamarguerite_pdf_boissons', [
    'type' => 'string',
    'sanitize_callback' => 'esc_url_raw',
    'default' => '',
  ]);
}

add_action('admin_enqueue_scripts', 'lamarguerite_pdf_menus_admin_assets');
function lamarguerite_pdf_menus_admin_assets($hook)
{
  // uniquement sur la page Réglages → PDF Menus
  if ($hook !== 'settings_page_pdf-menus-settings') return;

  // charge la médiathèque WP
  wp_enqueue_media();

  // charge jQuery
  wp_enqueue_script('jquery');

  // JS inline pour l'uploader
  $js = <<<JS
jQuery(function ($) {

  $('.js-pdf-upload').on('click', function (e) {
    e.preventDefault();

    var target = $(this).data('target');
    var \$input = $(target);

    if (typeof wp === 'undefined' || !wp.media) {
      alert("Media uploader WordPress non disponible.");
      return;
    }

    var frame = wp.media({
      title: 'Choisir un PDF',
      button: { text: 'Utiliser ce PDF' },
      library: { type: 'application/pdf' },
      multiple: false
    });

    frame.on('select', function () {
      var attachment = frame.state().get('selection').first().toJSON();
      \$input.val(attachment.url).trigger('change');
    });

    frame.open();

  });

});
JS;

  wp_add_inline_script('jquery', $js);
}

function lamarguerite_render_pdf_menus_settings_page()
{
  if (!current_user_can('manage_options')) return;

  $plats   = esc_url(get_option('lamarguerite_pdf_plats', ''));
  $boissons = esc_url(get_option('lamarguerite_pdf_boissons', ''));
  ?>

  <div class="wrap">
    <h1>PDF Menus</h1>

    <p>
      Ajoute ou remplace les PDF ici.  
      Les boutons “Plats” et “Boissons” du site seront mis à jour automatiquement.
    </p>

    <form method="post" action="options.php">

      <?php settings_fields('lamarguerite_pdf_menus'); ?>

      <table class="form-table" role="presentation">

        <tr>
          <th scope="row">
            <label for="lamarguerite_pdf_plats">PDF Plats</label>
          </th>

          <td>
            <input
              type="url"
              id="lamarguerite_pdf_plats"
              name="lamarguerite_pdf_plats"
              value="<?php echo $plats; ?>"
              class="regular-text"
              placeholder="URL du PDF Plats"
            >

            <button
              type="button"
              class="button js-pdf-upload"
              data-target="#lamarguerite_pdf_plats"
            >
              Choisir / Uploader
            </button>

            <?php if ($plats): ?>
              <p>
                <a href="<?php echo $plats; ?>" target="_blank" rel="noopener">
                  Voir le PDF
                </a>
              </p>
            <?php endif; ?>
          </td>
        </tr>

        <tr>
          <th scope="row">
            <label for="lamarguerite_pdf_boissons">PDF Boissons</label>
          </th>

          <td>
            <input
              type="url"
              id="lamarguerite_pdf_boissons"
              name="lamarguerite_pdf_boissons"
              value="<?php echo $boissons; ?>"
              class="regular-text"
              placeholder="URL du PDF Boissons"
            >

            <button
              type="button"
              class="button js-pdf-upload"
              data-target="#lamarguerite_pdf_boissons"
            >
              Choisir / Uploader
            </button>

            <?php if ($boissons): ?>
              <p>
                <a href="<?php echo $boissons; ?>" target="_blank" rel="noopener">
                  Voir le PDF
                </a>
              </p>
            <?php endif; ?>
          </td>
        </tr>

      </table>

      <?php submit_button('Enregistrer'); ?>

    </form>
  </div>

  <?php
}