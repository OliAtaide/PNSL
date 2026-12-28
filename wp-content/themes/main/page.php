<?php get_header(); ?>

<main class="page-shell">
<?php get_template_part('parts/page-banner'); ?>
<section class="w-full px-2">
    <div class="page-card font-body">
        <h1 class="text-3xl font-bold lg:text-3xl text-2xl uppercase pt-1 pb-3"><?php the_title(); ?></h1>
        <div class="font-article text-justify mt-4">
            <?php the_content(); ?>
        </div>
    </div>
</section>
</main>

<?php get_footer(); ?>
