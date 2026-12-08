<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="sticky-top bg-white border-bottom shadow-sm">
  <nav class="navbar navbar-expand-lg navbar-light py-3">
    <div class="container">
      <!-- Logo Aplikasi -->
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark fs-4" href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php if ( has_custom_logo() ) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          <div class="bg-brand text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            TK
          </div>
          <span class="jdul">Toko<span class="jdulsub text-brand">Ku</span></span>
        <?php endif; ?>
      </a>

      <!-- Mobile Navigation Toggler -->
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu Bar -->
      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        <?php
        if ( has_nav_menu( 'primary_menu' ) ) {
            wp_nav_menu( array(
                'theme_location' => 'primary_menu',
                'container'      => false,
                'menu_class'     => 'navbar-nav mx-auto mb-2 mb-lg-0 fw-medium gap-lg-3',
                'fallback_cb'    => false,
            ) );
        } else {
        ?>
          <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium gap-lg-3">
            <li class="nav-item"><a class="nav-link text-brand active" href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="#categories">Kategori</a></li>
            <li class="nav-item"><a class="nav-link" href="#products">Produk</a></li>
            <li class="nav-item"><a class="nav-link" href="#footer">Kontak</a></li>
          </ul>
        <?php } ?>

        <div class="d-flex align-items-center gap-3">
          <!-- Form Pencarian WordPress -->
          <form role="search" method="get" class="d-none d-lg-flex" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <div class="input-group" style="width: 200px;">
              <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
              <input type="search" class="form-control bg-light border-0 shadow-none fs-7" placeholder="Cari..." value="<?php echo get_search_query(); ?>" name="s">
            </div>
          </form>

          <!-- Keranjang Belanja (Terhubung WooCommerce jika aktif) -->
          <?php
          $cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#';
          $cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : '2';
          ?>
          <a href="<?php echo esc_url( $cart_url ); ?>" class="btn btn-light rounded-circle position-relative p-2 text-decoration-none" title="Keranjang Belanja">
            <i class="bi bi-bag fs-5 text-secondary"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-brand text-white fs-8">
              <?php echo esc_html( $cart_count ); ?>
            </span>
          </a>
        </div>
      </div>
    </div>
  </nav>
</header>
