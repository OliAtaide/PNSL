<?php
/* Template Name: MainPage */
get_header();

// Sem slides, a capa não deve ser sobreposta pelo conteúdo seguinte
$has_slides = wp_count_posts('slide')->publish > 0;
?>

<main class="bg-pale">
    <?php get_template_part('parts/index-header', null, array('has_slides' => $has_slides)) ?>
    <?php if ($has_slides) get_template_part('parts/index-carousel') ?>
    <?php get_template_part('parts/index-updates') ?>
    <?php get_template_part('parts/index-about') ?>
</main>

<?php get_footer() ?>