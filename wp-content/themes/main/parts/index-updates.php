<section class="relative w-full max-w-[960px] mx-auto bg-white rounded-t-2xl p-6">

    <h2 class="section-title border-b border-black mt-[59px] pb-[10px]">Últimas Atualizações</h2>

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

    <a href="/atualizacoes" class="w-full liturgical-color-bg text-white flex justify-center items-center h-[34px] rounded mx-auto max-w-[360px] mt-4 font-semibold" >Ver Mais</a>

</section>