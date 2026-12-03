<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<base href="<?php echo esc_url( trailingslashit( get_stylesheet_directory_uri() ) ); ?>">
<!-- Favicon -->
<link rel="icon" type="image/png" sizes="56x56" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/fav-icon/icons.png' ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> style="background: #fffffff5;">
<?php wp_body_open(); ?>
<!-- ========== NAVBAR ========== -->
<nav class="navbar" id="mainNavbar">
  <div class="logo"><a class="active_header" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/roha logo-01.png' ); ?>" alt="logo" height="45px"></a></div>
  <div class="right-nav">
    <?php
    wp_nav_menu( array(
      'theme_location' => 'primary',
      'container'      => false,
      'menu_id'        => 'navLinks',
      'menu_class'     => 'nav-links',
      'depth'          => 1,
      'fallback_cb'    => 'roha_primary_nav_fallback',
    ) );
    ?>
    <button class="expand-menu-btn" id="expandMenuBtn" aria-label="Expand menu">
      <i class="fas fa-chevron-circle-down"></i>&nbsp;<span style="font-size:0.65rem;font-family:'Poppins',sans-serif;font-weight:700;letter-spacing:0.12em;">MENU</span>
    </button>
    <button class="menu-toggle-btn" id="sidebarToggleBtn" aria-label="Menu">
      <i class="fas fa-bars"></i>
    </button>
  </div>
</nav>

<!-- ========== SIDEBAR ========== -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar-offcanvas" id="sideDrawer">
  <div class="sidebar-header">
    <a class="active_header" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/roha logo-01.png' ); ?>" alt="logo"></a>
    <button class="close-sidebar" id="closeSidebarBtn">×</button>
  </div>
  <?php
  wp_nav_menu( array(
    'theme_location' => 'sidebar',
    'container'      => false,
    'menu_class'     => 'sidebar-menu',
    'depth'          => 1,
    'fallback_cb'    => 'roha_sidebar_nav_fallback',
  ) );
  ?>
  <div class="sidebar-contact d-none">
    <p><i class="fas fa-map-marker-alt"></i> 379 Cape Verde Street, A4 Building, 6th Floor, Addis Ababa</p>
    <p><i class="fas fa-phone-alt"></i> +251 1163 93 910</p>
    <p><i class="fas fa-envelope"></i> info@rohahealth.com</p>
    <div class="social-sidebar">
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-linkedin-in"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-facebook-f"></i></a>
    </div>
  </div>
</div>
