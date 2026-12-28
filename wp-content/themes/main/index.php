<?php get_header(); ?>

<main class="page-shell">
<?php get_template_part('parts/page-banner'); ?>
<section class="page-card">

    <h1 class="section-title border-b border-black pb-[10px]"><?php echo is_search() ? 'Busca: ' . esc_html(get_search_query(false)) : 'Últimas atualizações'; ?></h1>

    <?php if (have_posts()): ?>
        <?php while (have_posts()): the_post(); ?>
            <?php get_template_part('parts/post-card'); ?>
        <?php endwhile; ?>
        <?php the_posts_pagination(array('prev_next' => false)); ?>
    <?php else: ?>
        <p>Nenhuma matéria encontrada.</p>
    <?php endif; ?>

</section>
</main>

<?php get_footer(); ?>
