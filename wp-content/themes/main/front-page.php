<?php
/* Template Name: MainPage */
get_header();
?>

<main>
    <?php get_template_part('/parts/index-header') ?>
    <?php get_template_part('parts/index-carousel') ?>
    <?php get_template_part('parts/index-updates') ?>
    <?php get_template_part('parts/index-about') ?>
</main>

<?php get_footer() ?>