<?php get_header(); ?>

<main class="container py-5">
  <div class="mb-4">
    <h2 class="fw-bold">
      <?php
      if ( is_search() ) {
          printf( 'Hasil Pencarian: "%s"', esc_html( get_search_query() ) );
      } elseif ( is_archive() ) {
          the_archive_title();
      } else {
          echo 'Daftar Konten';
      }
      ?>
    </h2>
  </div>

  <div class="row g-4">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <div class="col-sm-6 col-lg-3">
        <div class="product-card bg-white h-100 d-flex flex-column">
          <div class="position-relative bg-light overflow-hidden" style="height: 220px;">
            <?php
            $thumb = has_post_thumbnail()
                ? get_the_post_thumbnail_url( get_the_ID(), 'medium' )
                : 'https://placehold.co/400x400/f1f5f9/475569?text=TokoKu';
            ?>
            <img src="<?php echo esc_url( $thumb ); ?>" class="w-100 h-100 object-fit-cover" alt="<?php the_title_attribute(); ?>">
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <h6 class="fw-bold mb-2 text-dark">
              <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"><?php the_title(); ?></a>
            </h6>
            <p class="text-muted small mb-3"><?php echo wp_trim_words( get_the_excerpt(), 12 ); ?></p>
            <div class="mt-auto pt-2 border-top">
              <a href="<?php the_permalink(); ?>" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold w-100">Lihat Detail</a>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; else : ?>
      <div class="col-12">
        <div class="alert alert-light border">Belum ada konten atau produk yang sesuai.</div>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
