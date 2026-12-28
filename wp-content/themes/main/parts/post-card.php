<?php
// Cartão de matéria usado em todas as listagens. Deve ser chamado dentro do loop.
// Aceita $args['heading'] ('h2' por padrão) para manter a hierarquia de títulos.
$heading = isset($args['heading']) && $args['heading'] === 'h3' ? 'h3' : 'h2';
?>
<article class="post-card flex flex-col lg:flex-row gap-3 lg:gap-5 py-6 lg:border-b border-black">
  <a href="<?php the_permalink(); ?>" class="post-card-image" tabindex="-1" aria-hidden="true">
    <?php if (has_post_thumbnail()): ?>
      <?php the_post_thumbnail('medium_large', array('alt' => '')); ?>
    <?php endif; ?>
  </a>
  <div class="flex-1 min-w-0">
    <div class="flex gap-2 items-center text-sm lg:text-base">
      <span class="text-navy font-bold uppercase"><?php echo esc_html(pnsl_post_pastoral()); ?></span>
      <span class="border-l border-black pl-2 font-light"><?php echo esc_html(get_the_date('d-m-Y')); ?></span>
    </div>
    <<?php echo $heading; ?> class="text-2xl font-bold mt-1 mb-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $heading; ?>>
    <p class="text-sm font-light leading-[150%] lg:text-justify"><?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?></p>
  </div>
</article>
