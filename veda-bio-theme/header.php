<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="dark">
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php
  $veda_title = is_front_page() ? get_bloginfo('name') . ' — ' . get_bloginfo('description') : wp_get_document_title();
  $veda_desc  = is_front_page() ? get_bloginfo('description') : (get_post_meta(get_queried_object_id(), '_veda_meta_desc', true) ?: get_bloginfo('description'));
  $veda_logo  = get_theme_mod('custom_logo') ? wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') : get_template_directory_uri() . '/images/Veda-Bio_090626-02.png';
  ?>
  <title><?php echo esc_html($veda_title); ?></title>
  <meta name="description" content="<?php echo esc_attr($veda_desc); ?>" />
  <meta name="keywords" content="biomarker testing, personalized longevity, at-home blood test, healthspan optimization, peptide therapy, cellular health, biological age test, personalized nutrition, NAD+ precursors, liposomal supplements" />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <meta name="author" content="Veda Bio" />
  <link rel="canonical" href="<?php echo esc_url(get_permalink() ?: home_url('/')); ?>" />

  <!-- Open Graph -->
  <meta property="og:type" content="<?php echo is_front_page() ? 'website' : 'article'; ?>" />
  <meta property="og:title" content="<?php echo esc_attr($veda_title); ?>" />
  <meta property="og:description" content="<?php echo esc_attr($veda_desc); ?>" />
  <meta property="og:url" content="<?php echo esc_url(get_permalink() ?: home_url('/')); ?>" />
  <meta property="og:site_name" content="<?php bloginfo('name'); ?>" />
  <meta property="og:locale" content="<?php echo get_locale(); ?>" />
  <meta property="og:image" content="<?php echo esc_url($veda_logo); ?>" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?php echo esc_attr($veda_title); ?>" />
  <meta name="twitter:description" content="<?php echo esc_attr($veda_desc); ?>" />
  <meta name="twitter:image" content="<?php echo esc_url($veda_logo); ?>" />

  <meta name="theme-color" content="#060C1A" />
  <link rel="icon" href="<?php echo esc_url(get_template_directory_uri() . '/favicon.ico'); ?>" sizes="32x32" />

  <?php wp_head(); ?>

  <!-- Preconnect for fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ═══════════════════════════ HEADER ═══════════════════════════ -->
<header class="header" id="main-header">
  <nav class="nav-container">
    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Veda Bio Home">
      <?php if (has_custom_logo()) {
        the_custom_logo();
      } else { ?>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/Veda-Bio_090626-01.png'); ?>" alt="Veda Bio — personalized longevity and biomarker optimization" width="140" height="40" class="nav-logo custom-logo" id="nav-logo" />
      <?php } ?>
    </a>

    <?php
    $header_fallback = '<li><a href="' . esc_url(home_url('/')) . '#hero">Home</a></li>
      <li><a href="' . esc_url(home_url('/')) . '#about">About</a></li>
      <li><a href="' . esc_url(home_url('/')) . '#how-it-works">Science</a></li>
      <li><a href="' . esc_url(home_url('/')) . '#features">Biomarkers</a></li>
      <li><a href="' . esc_url(home_url('/')) . '#quiz">Protocol Quiz</a></li>
      <li><a href="' . esc_url(home_url('/')) . '#pricing">Plans</a></li>
      <li><a href="' . esc_url(home_url('/')) . '#contact">Contact</a></li>
      <li><a href="' . esc_url(home_url('/blog/')) . '">Blog</a></li>';
    ?>
    <ul class="nav-links">
      <?php
      if (has_nav_menu('primary')) {
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'container'      => '',
          'items_wrap'     => '%3$s',
          'fallback_cb'    => '__return_false',
          'depth'          => 1,
        ));
      } else {
        echo $header_fallback;
      }
      ?>
    </ul>

    <div class="nav-actions">
      <button class="theme-toggle" id="theme-toggle" aria-label="Toggle light/dark mode">
        <div class="theme-toggle-thumb" id="theme-icon-wrap">
          <svg id="theme-icon" class="theme-icon-moon" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          <svg id="theme-icon-sun" class="theme-icon-sun" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        </div>
      </button>
      <a href="<?php echo esc_url(home_url('/')) . '#pricing'; ?>" class="btn-primary nav-cta-desktop" style="padding:10px 20px;font-size:0.8rem;">Get Started</a>
      <button class="hamburger" id="hamburger" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>
</header>

<!-- Mobile Nav -->
<div class="mobile-overlay" id="mobile-overlay"></div>
<nav class="mobile-nav" id="mobile-nav" aria-label="Mobile navigation">
  <button class="mobile-close" id="mobile-close" aria-label="Close menu">&#10005;</button>
  <?php
  if (has_nav_menu('primary')) {
    wp_nav_menu(array(
      'theme_location' => 'primary',
      'container'      => '',
      'items_wrap'     => '%3$s',
      'fallback_cb'    => '__return_false',
      'depth'          => 1,
    ));
  } else {
    echo $header_fallback;
  }
  ?>
  <div class="mobile-nav-cta">
    <a href="<?php echo esc_url(home_url('/')) . '#pricing'; ?>" class="btn-primary" style="width:100%;justify-content:center;">Initiate Baseline Assessment</a>
  </div>
</nav>

<main>