<section class="w-full max-w-[960px] mx-auto bg-white rounded-t-2xl p-6">

    <h2 class="liturgical-color text-2xl liturgical-color font-bold border-b mt-[59px] pb-[10px] uppercase">Últimas Atualizações</h2>

    <?php
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 3,
    );
    $query = new WP_Query($args);

    if ( $query->have_posts() ) :
        while ( $query->have_posts() ) : $query->the_post();
            // Formata a data para dd-mm-aaaa
            $post_date = get_the_date('d-m-Y');
            ?>
            <div class="border-b py-8">
                <div class="flex gap-1 items-center">
                    <div class="liturgical-color font-bold leading-[135%] tracking-[-1%] font-base">
                        PASCOM
                    </div>
                    <div>
                        | <?php echo $post_date; ?>
                    </div>
                </div>
                <h2 class="text-2xl font-bold"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p class="text-sm font-light leading-[150%] tracking-[-1%]"><?php the_excerpt(); ?></p>
            </div>
            <?php
        endwhile;
        wp_reset_postdata();
    else :
        echo '<p>No posts found.</p>';
    endif;
    ?>

    <a href="/atualizacoes" class="w-full liturgical-color-bg text-white flex justify-center items-center h-[34px] rounded mx-auto max-w-[360px] mt-4 font-semibold" >Ver Mais</a>

</section>