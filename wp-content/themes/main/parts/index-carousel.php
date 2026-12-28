<?php
$args = array(
  'post_type' => 'slide',
  'posts_per_page' => -1,
);
$query = new WP_Query($args);
?>

<div class="w-full max-w-[960px] mx-auto px-4 lg:px-0">
  <div class="swiper swiper-carousel mySwiper">
    <div class="swiper-wrapper">
      <?php
      if ($query->have_posts()):
        while ($query->have_posts()):
          $query->the_post();
      ?>
          <div class="swiper-slide">
            <div class="swiper-slide-info">
              <div class="swiper-slide-title">
                <?= get_the_title(); ?>
              </div>
              <div class="swiper-slide-text">
                <?= get_the_excerpt(); ?>
              </div>
            </div>
            <img class="w-full" src="<?= esc_url(get_the_post_thumbnail_url() ?: 'https://placehold.co/960x540'); ?>" alt="">
          </div>
      <?php
        endwhile;
      endif;
      wp_reset_postdata();
      ?>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</div>

<!-- Initialize Swiper -->
<script>
  var swiper = new Swiper(".mySwiper", {
    loop: true,
    pagination: {
      el: ".swiper-pagination",
    },
    autoplay: {
      delay: 2500,
      disableOnInteraction: false,
    },
  });
</script>