<footer id="footer" class="bg-dark text-white pt-5 pb-4 border-top border-secondary">
  <div class="container">
    <div class="row g-4 pb-5 border-bottom border-secondary">
      <!-- Kolom Brand -->
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-2 mb-3">
          <div class="bg-brand text-white rounded-3 d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px;">TK</div>
          <span class="fs-4 fw-bold">Toko<span class="text-brand">Ku</span></span>
        </div>
        <p class="text-secondary small mb-3">Template toko online bersih dan elegan yang siap dikonversi ke dalam WordPress theme files.</p>
      </div>

      <!-- Kolom Navigasi Footer -->
      <div class="col-6 col-lg-3">
        <h6 class="text-white fw-bold mb-3 text-uppercase fs-7">Navigasi Footer</h6>
        <?php
        if ( has_nav_menu( 'footer_menu' ) ) {
            wp_nav_menu( array(
                'theme_location' => 'footer_menu',
                'container'      => false,
                'menu_class'     => 'list-unstyled small text-secondary d-flex flex-column gap-2',
                'fallback_cb'    => false,
            ) );
        } else {
        ?>
          <ul class="list-unstyled small text-secondary d-flex flex-column gap-2">
            <li><a href="#" class="text-decoration-none text-secondary">Tentang Kami</a></li>
            <li><a href="#" class="text-decoration-none text-secondary">Kebijakan Privasi</a></li>
            <li><a href="#" class="text-decoration-none text-secondary">Syarat & Ketentuan</a></li>
          </ul>
        <?php } ?>
      </div>

      <!-- Kolom Informasi Kontak -->
      <div class="col-lg-5">
        <h6 class="text-white fw-bold mb-3 text-uppercase fs-7">Informasi Kontak</h6>
        <ul class="list-unstyled small text-secondary d-flex flex-column gap-2">
          <li><i class="bi bi-geo-alt text-brand me-2"></i> Jl. Sudirman No. 88, Jakarta Selatan</li>
          <li><i class="bi bi-telephone text-brand me-2"></i> +62 812-3456-7890</li>
          <li><i class="bi bi-envelope text-brand me-2"></i> support@tokoku.id</li>
        </ul>
      </div>
    </div>

    <div class="pt-4 text-center text-secondary small">
      <p class="m-0">&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All Rights Reserved. Built for WordPress Conversion.</p>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
