<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Setup Fitur Dasar Theme
 */
function tokoku_theme_setup() {
    // Otomatis kelola tag <title> di <head>
    add_theme_support( 'title-tag' );

    // Aktifkan Featured Image (Thumbnail Produk/Post)
    add_theme_support( 'post-thumbnails' );

    // Dukungan Custom Logo
    add_theme_support( 'custom-logo', array(
        'height'      => 40,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Dukungan WooCommerce (opsional jika plugin WooCommerce diaktifkan)
    add_theme_support( 'woocommerce' );

    // Daftarkan Lokasi Menu Navigasi
    register_nav_menus( array(
        'primary_menu' => __( 'Menu Utama Header', 'tokoku' ),
        'footer_menu'  => __( 'Menu Navigasi Footer', 'tokoku' ),
    ) );
}
add_action( 'after_setup_theme', 'tokoku_theme_setup' );

/**
 * Enqueue Styles dan Scripts (Bootstrap 5, Icons, Google Fonts, Style.css)
 */
function tokoku_enqueue_assets() {
    // Google Fonts: Inter
    wp_enqueue_style(
        'tokoku-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Bootstrap 5.3.8 CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        array(),
        '5.3.8'
    );

    // Bootstrap Icons 1.11.3
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
        array(),
        '1.11.3'
    );

    // Main Theme style.css
    wp_enqueue_style(
        'tokoku-main-style',
        get_stylesheet_uri(),
        array( 'bootstrap-css' ),
        '1.0.0'
    );

    // Bootstrap JS Bundle
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.8',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'tokoku_enqueue_assets' );
