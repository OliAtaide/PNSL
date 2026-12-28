<?php get_header(); ?>

<section class="w-full px-2">
    <div class="container mx-auto px-4 bg-white rounded-t-xl font-body p-4 lg:px-[103px] lg:py-[29px]">
        <h1 class="text-3xl font-bold lg:text-3xl text-2xl uppercase pt-1 pb-3"><?php the_title(); ?></h1>
        <div class="font-article text-justify mt-4">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
