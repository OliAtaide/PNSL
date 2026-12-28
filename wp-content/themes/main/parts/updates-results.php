<?php
// Resultados da página Atualizações, usados no carregamento normal e no filtro via AJAX.
$filters = $args['filters'];
$paged = $args['paged'];
$query = new WP_Query(pnsl_updates_query_args($filters, $paged));

if ($query->have_posts()):
    while ($query->have_posts()):
        $query->the_post();
        get_template_part('parts/post-card');
    endwhile;
    wp_reset_postdata();

    $links = paginate_links(array(
        'base' => home_url('/atualizacoes/') . '%_%',
        'format' => 'page/%#%/',
        'current' => $paged,
        'total' => $query->max_num_pages,
        'add_args' => array_map('rawurlencode', array_filter($filters)),
        'prev_next' => false,
    ));
    if ($links):
        ?>
        <nav class="pagination" aria-label="Páginas de atualizações">
            <span>PÁGINA</span> <?php echo $links; ?>
        </nav>
        <?php
    endif;
else:
    ?>
    <p class="py-8">Nenhuma matéria encontrada.</p>
    <?php
endif;
