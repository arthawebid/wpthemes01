<?php get_header(); ?>

<main>
  <!-- Hero Section -->
  <section class="py-5 bg-dark text-white rounded-bottom-5 mb-5" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); padding: 5rem 0;">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="badge bg-primary bg-opacity-25 text-brand px-3 py-2 rounded-pill fw-semibold mb-3">
            <i class="bi bi-stars me-1"></i> Koleksi Unggulan <?php bloginfo( 'name' ); ?>
          </span>
          <h1 class="display-4 fw-bold lh-base mb-3">Solusi Toko Online <span class="text-info">Siap Pakai</span></h1>
          <p class="lead text-secondary mb-4"><?php bloginfo( 'description' ); ?></p>
          <a href="#products" class="btn btn-brand btn-lg px-4 py-3 rounded-pill fw-semibold">
            Jelajahi Produk <i class="bi bi-arrow-right ms-2"></i>
          </a>
        </div>
        <div class="col-lg-5 text-center">
          <img src="https://placehold.co/450x450/1e1b4b/ffffff?text=WP+Theme+Banner" class="img-fluid rounded-4 shadow-lg border border-secondary border-opacity-25" alt="Banner">
        </div>
      </div>
    </div>
  </section>

  <!-- Bagian Kategori -->
  <section id="categories" class="py-4 container mb-5">
    <div class="mb-4">
      <h6 class="text-uppercase text-brand fw-bold fs-7 mb-1">Taksonomi Kategori</h6>
      <h2 class="fw-bold m-0">Kategori Pilihan</h2>
    </div>

    <div class="row g-4">
      <?php
      $taxonomy   = taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'category';
      $categories = get_terms( array(
          'taxonomy'   => $taxonomy,
          'hide_empty' => false,
          'number'     => 4,
      ) );

      if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
          foreach ( $categories as $cat ) :
      ?>
        <div class="col-6 col-md-3">
          <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="text-decoration-none">
            <div class="bg-white p-4 text-center rounded-4 border shadow-sm h-100">
              <div class="bg-light text-brand rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-shop fs-4"></i>
              </div>
              <h5 class="fw-bold fs-6 text-dark mb-1"><?php echo esc_html( $cat->name ); ?></h5>
              <p class="text-muted fs-8 m-0"><?php echo esc_html( $cat->count ); ?> Produk</p>
            </div>
          </a>
        </div>
      <?php
          endforeach;
      else :
      ?>
        <!-- Fallback jika belum ada kategori -->
        <div class="col-6 col-md-3">
          <a href="#" class="text-decoration-none">
            <div class="bg-white p-4 text-center rounded-4 border shadow-sm h-100">
              <div class="bg-light text-brand rounded-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-shop fs-4"></i>
              </div>
              <h5 class="fw-bold fs-6 text-dark mb-1">Pakaian Pria</h5>
              <p class="text-muted fs-8 m-0">12 Produk</p>
            </div>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Bagian Katalog Produk -->
  <section id="products" class="py-5 bg-white border-top border-bottom">
    <div class="container">
      <div class="row align-items-center mb-5">
        <div class="col-md-6">
          <h6 class="text-uppercase text-brand fw-bold fs-7 mb-1">Daftar Produk</h6>
          <h2 class="fw-bold m-0">Katalog Produk Terbaru</h2>
        </div>
      </div>

      <div class="row g-4">
        <?php
        $post_type = post_type_exists( 'product' ) ? 'product' : 'post';
        $query     = new WP_Query( array(
            'post_type'      => $post_type,
            'posts_per_page' => 8,
            'post_status'    => 'publish',
        ) );

        if ( $query->have_posts() ) :
            while ( $query->have_posts() ) :
                $query->the_post();
                $thumb_url = has_post_thumbnail()
                    ? get_the_post_thumbnail_url( get_the_ID(), 'medium' )
                    : 'https://placehold.co/400x400/f1f5f9/475569?text=' . urlencode( get_the_title() );

                // Ambil harga WooCommerce atau custom field 'harga'
                $price_html = 'Rp 450.000';
                if ( function_exists( 'wc_get_product' ) && $post_type === 'product' ) {
                    $product    = wc_get_product( get_the_ID() );
                    $price_html = $product ? $product->get_price_html() : $price_html;
                } elseif ( get_post_meta( get_the_ID(), 'harga', true ) ) {
                    $price_html = 'Rp ' . number_format( (float) get_post_meta( get_the_ID(), 'harga', true ), 0, ',', '.' );
                }

                // Ambil kategori pertama
                $terms    = get_the_terms( get_the_ID(), $taxonomy );
                $cat_name = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Umum';
        ?>
          <div class="col-sm-6 col-lg-3">
            <div class="product-card bg-white h-100 d-flex flex-column">
              <div class="position-relative bg-light overflow-hidden" style="height: 220px;">
                <span class="position-absolute top-0 start-0 m-3 badge bg-brand shadow-sm">Baru</span>
                <a href="<?php the_permalink(); ?>">
                  <img src="<?php echo esc_url( $thumb_url ); ?>" class="w-100 h-100 object-fit-cover" alt="<?php the_title_attribute(); ?>">
                </a>
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <span class="text-muted fs-8 mb-1"><?php echo esc_html( $cat_name ); ?></span>
                <h6 class="fw-bold mb-2 text-dark">
                  <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a>
                </h6>
                <div class="mt-auto d-flex align-items-center justify-content-between pt-2 border-top">
                  <span class="fw-bold text-dark"><?php echo wp_kses_post( $price_html ); ?></span>
                  <a href="<?php the_permalink(); ?>" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">Beli</a>
                </div>
              </div>
            </div>
          </div>
        <?php
            endwhile;
            wp_reset_postdata();
        else :
        ?>
          <!-- Fallback Kartu Produk Contoh -->
          <div class="col-sm-6 col-lg-3">
            <div class="product-card bg-white h-100 d-flex flex-column">
              <div class="position-relative bg-light overflow-hidden" style="height: 220px;">
                <span class="position-absolute top-0 start-0 m-3 badge bg-brand shadow-sm">Baru</span>
                <img src="https://placehold.co/400x400/f1f5f9/475569?text=Product+1" class="w-100 h-100 object-fit-cover" alt="Product">
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <span class="text-muted fs-8 mb-1">Aksesoris</span>
                <h6 class="fw-bold mb-2 text-dark">Jam Tangan Minimalist</h6>
                <div class="mt-auto d-flex align-items-center justify-content-between pt-2 border-top">
                  <span class="fw-bold text-dark">Rp 450.000</span>
                  <button class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">Beli</button>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
