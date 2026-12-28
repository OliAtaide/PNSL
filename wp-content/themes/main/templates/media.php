<?php /*Template Name: Mídia */

$filters = pnsl_album_filters($_GET);
$is_filtered = (bool) array_filter($filters);
$query = new WP_Query(pnsl_album_query_args($filters));
$page_url = home_url('/midia/');

get_header();
?>

<main class="page-shell">
  <?php get_template_part('parts/page-banner'); ?>

  <div class="media">
    <div class="w-full max-w-[1140px] mx-auto px-4 xl:px-0">
      <h1 class="container-title">Mídias dos eventos/celebrações</h1>
      <div class="container-subtitle">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
          <path d="M64 480H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H288c-10.1 0-19.6-4.7-25.6-12.8L243.2 57.6C231.1 41.5 212.1 32 192 32H64C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64z" />
        </svg>
        Ao clicar no link, você será redirecionado ao drive contendo as mídias.
      </div>

      <?php if ($query->have_posts()): ?>
        <div class="swiper swiper-media">
          <div class="swiper-wrapper">
            <?php while ($query->have_posts()):
                $query->the_post();
                $date = DateTime::createFromFormat('!Ymd', (string) get_post_meta(get_the_ID(), 'data_evento', true));
                ?>
              <a class="swiper-slide" href="<?php echo esc_url(get_post_meta(get_the_ID(), 'link_drive', true)); ?>" target="_blank" rel="noopener">
                <?php the_post_thumbnail('large', array('alt' => '')); ?>
                <span class="swiper-slide-info">
                  <span class="swiper-slide-title"><?php the_title(); ?></span>
                  <?php if ($date): ?>
                    <span class="swiper-slide-text"><?php echo esc_html($date->format('d-m-Y')); ?></span>
                  <?php endif; ?>
                </span>
              </a>
            <?php endwhile;
            wp_reset_postdata(); ?>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      <?php else: ?>
        <p class="py-12 text-center"><?php echo $is_filtered ? 'Nenhum álbum encontrado para esta busca.' : 'Nenhum álbum publicado ainda.'; ?></p>
      <?php endif; ?>

      <h2 class="container-title mt-4 mb-3">Filtro de busca</h2>
      <form class="media-filter" action="<?php echo esc_url($page_url); ?>" method="get">
        <input class="media-filter-name" type="text" name="evento" value="<?php echo esc_attr($filters['evento']); ?>" placeholder="Nome do Evento" aria-label="Nome do evento">
        <input type="date" name="data" value="<?php echo esc_attr($filters['data']); ?>" aria-label="Eventos a partir de" title="Eventos a partir de">
        <button type="submit">BUSCAR</button>
        <?php if ($is_filtered): ?>
          <a class="self-center underline text-navy" href="<?php echo esc_url($page_url); ?>">Limpar busca</a>
        <?php endif; ?>
      </form>
    </div>
  </div>
</main>

<?php get_footer(); ?>
