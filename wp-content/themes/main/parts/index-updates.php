<section class="w-full max-w-[960px] mx-auto px-4 lg:px-0 pt-10 lg:pt-20 pb-10 lg:pb-20">

    <h2 class="section-title lg:border-b border-black pb-[10px] lg:!text-[32px]">Últimas Atualizações</h2>

    <?php
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 3,
    );
    $query = new WP_Query($args);

    if ( $query->have_posts() ) :
        while ( $query->have_posts() ) : $query->the_post();
            get_template_part('parts/post-card', null, array('heading' => 'h3'));
        endwhile;
        wp_reset_postdata();
    else :
        echo '<p>Nenhuma matéria encontrada.</p>';
    endif;
    ?>

    <a href="/atualizacoes/" class="lg:hidden w-full liturgical-color-bg text-white flex justify-center items-center h-[44px] rounded-lg mt-4 font-semibold">Ver Mais</a>
    <a href="/atualizacoes/" class="hidden lg:inline-block mt-8 text-navy text-xl font-semibold uppercase hover:underline">Clique aqui para mais atualizações</a>

</section>