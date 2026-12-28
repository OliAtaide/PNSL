<?php /* Template Name: Eventos */

$query = new WP_Query(pnsl_event_query_args());
$weekdays = array('Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado');
$months = array('JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ');

get_header();
?>

<main class="page-shell">
  <?php get_template_part('parts/page-banner'); ?>

  <div class="page-card">
    <h1 class="section-title pb-2 border-b border-black">Próximos eventos</h1>

    <?php if ($query->have_posts()): ?>
      <?php while ($query->have_posts()):
          $query->the_post();
          $date = DateTime::createFromFormat('!Ymd', (string) get_post_meta(get_the_ID(), 'data_evento', true));
          if (!$date) {
              continue;
          }
          // O ACF grava o horário como HH:MM:SS; aqui vira "19h" ou "19h30"
          $time = str_replace('h00', 'h', str_replace(':', 'h', substr((string) get_post_meta(get_the_ID(), 'hora_evento', true), 0, 5)));
          $place = (string) get_post_meta(get_the_ID(), 'local_evento', true);
          ?>
        <article class="flex flex-col lg:flex-row gap-3 lg:gap-5 py-6 lg:border-b border-black">
          <div class="post-card-image">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('medium_large', array('alt' => '')); ?>
            <?php else: ?>
              <div class="event-date" aria-hidden="true">
                <span class="event-date-day"><?php echo esc_html($date->format('d')); ?></span>
                <span><?php echo esc_html($months[(int) $date->format('n') - 1]); ?></span>
              </div>
            <?php endif; ?>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm lg:text-base">
              <time class="text-navy font-bold" datetime="<?php echo esc_attr($date->format('Y-m-d')); ?>"><?php echo esc_html($weekdays[(int) $date->format('w')] . ', ' . $date->format('d-m-Y')); ?></time>
              <?php if ($time !== ''): ?>
                <span class="border-l border-black pl-2 ml-1 font-light"><?php echo esc_html($time); ?></span>
              <?php endif; ?>
            </p>
            <h2 class="text-2xl font-bold mt-1 mb-2 break-words"><?php the_title(); ?></h2>
            <?php if ($place !== ''): ?>
              <p class="font-light"><span class="font-semibold">Local:</span> <?php echo esc_html($place); ?></p>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile;
      wp_reset_postdata(); ?>
    <?php else: ?>
      <p class="py-8">Nenhum evento programado no momento.</p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
