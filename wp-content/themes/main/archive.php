<?php get_header(); ?>

<section class="container mx-auto bg-white rounded-t-2xl p-6">

    <h1 class="text-2xl liturgical-color font-bold border-b pb-[10px] uppercase"><?php the_archive_title(); ?></h1>

    <?php if (have_posts()): ?>
        <?php while (have_posts()): the_post(); ?>
            <div class="border-b py-8">
                <div class="flex gap-1 items-center">
                    <div class="liturgical-color font-bold leading-[135%] tracking-[-1%] font-base">
                        <?php echo get_the_category_list(', '); ?>
                    </div>
                    <div>
                        | <?php echo get_the_date('d-m-Y'); ?>
                    </div>
                </div>
                <h2 class="text-2xl font-bold"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p class="text-sm font-light leading-[150%] tracking-[-1%]"><?php the_excerpt(); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No posts found.</p>
    <?php endif; ?>

</section>

<?php get_footer(); ?>
