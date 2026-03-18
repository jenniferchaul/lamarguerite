<!DOCTYPE html>
<html lang="<?= get_bloginfo('language'); ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>

<!-- TOP BAR -->
<div class="top-bar">
  <div class="top-bar__container">
    <div class="top-bar__socials">
      <a href="tel:+33629841579" aria-label="Téléphone"><i class="fas fa-phone-alt"></i></a>
      <a href="mailto:labrocheduboucher@gmail.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
      <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
      <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
    </div>
  </div>
</div>

<!-- HEADER -->
<header class="site-header">
  <div class="container-menu">

    <div class="logo-menu">
      <a href="<?= home_url('/') ?>">
        <img class="img-logo" src="<?= get_theme_file_uri('assets/images/logo.png') ?>" alt="Logo La Marguerite">
      </a>
    </div>

    <button class="hamburger" id="burger"
      aria-controls="menu"
      aria-expanded="false"
      aria-label="Ouvrir le menu">
      <span class="hamburger_line line1"></span>
      <span class="hamburger_line line2"></span>
      <span class="hamburger_line line3"></span>
    </button>

  </div>
</header>

<!-- MENU MOBILE -->
<nav id="menu" class="menu-mobile" aria-label="Navigation mobile">
  <ul class="menu-mobile__list">

    <li><a href="<?= home_url('/') ?>">Accueil</a></li>
    <li><a href="<?= home_url('/menu') ?>">Menu</a></li>
    <li><a href="<?= home_url('/galerie') ?>">Galerie</a></li>
    <li><a href="<?= home_url('/contact') ?>">Contact</a></li>

    <!-- téléphone (mobile uniquement) -->
    <li class="menu-mobile__phone">
      <a href="tel:+33476951524">
        <i class="fas fa-phone-alt"></i>
        04&nbsp;76&nbsp;95&nbsp;15&nbsp;24
      </a>
    </li>

  </ul>
</nav>