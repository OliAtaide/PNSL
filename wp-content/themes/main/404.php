<?php get_header(); ?>

<main class="page-shell">
<?php get_template_part('parts/page-banner'); ?>
<section class="page-card text-center">
    <h1 class="text-3xl font-bold liturgical-color">404</h1>
    <p class="text-base font-light mt-2">A página que você procura não foi encontrada.</p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block mt-6 liturgical-color-bg text-white uppercase rounded font-bold text-base px-4 py-2">
        Voltar para o início
    </a>
</section>
</main>

<?php get_footer(); ?>
