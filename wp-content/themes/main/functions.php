<?php


function enqueue_styles_and_scripts()
{
    // Importar Tailwind CSS
    wp_enqueue_style('tailwind-css', get_template_directory_uri() . '/src/output.css');

    // Importar style.css localizado dentro da pasta do tema
    wp_enqueue_style('global-style', get_template_directory_uri() . '/style.css', array(), false, 'all');

    // Importar JavaScript personalizado
    wp_enqueue_script('liturgy-script', get_template_directory_uri() . '/assets/scripts/liturgy.js', array(), false, true);

    // Buscar a cor da API e passá-la para o JavaScript
    $liturgical_color = get_liturgical_color();
    wp_localize_script('liturgy-script', 'liturgiaData', array(
        'cor' => $liturgical_color
    ));

    // Importar script do filtro e passar a URL do AJAX
    wp_enqueue_script('filter-script', get_template_directory_uri() . '/assets/scripts/filter.js', array(), false, true);
    wp_localize_script('filter-script', 'ajaxConfig', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('filter_posts_nonce'),
    ));
}

add_action('wp_enqueue_scripts', 'enqueue_styles_and_scripts');

function enqueue_swiper(): void
{
    wp_enqueue_style('style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js');
}

add_action('wp_enqueue_scripts', 'enqueue_swiper');

function register_theme_supports()
{
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'register_theme_supports');

add_action('init', 'register_slide_post_type');
function register_slide_post_type()
{
    $labels = array(
        'name' => _x('Slides', 'post type general name'),
        'singular_name' => _x('Slide', 'post type singular name'),
    );
    $args = array(
        'labels' => $labels,
        'description' => 'My custom post type',
        'public' => true,
        "supports" => ["title", "author", "thumbnail", "excerpt"],
    );
    register_post_type('slide', $args);
}

function get_liturgical_color()
{
    $cached = get_transient('liturgical_color');
    if ($cached !== false) {
        return $cached;
    }

    $response = wp_remote_get('https://liturgia.up.railway.app/');

    if (is_wp_error($response)) {
        return 'transparent';
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    $color = isset($data['cor']) ? $data['cor'] : 'transparent';

    set_transient('liturgical_color', $color, HOUR_IN_SECONDS);

    return $color;
}

function filter_posts()
{
    check_ajax_referer('filter_posts_nonce', 'nonce');

    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 10,
        's' => isset($_POST['title']) ? sanitize_text_field($_POST['title']) : '',
    );

    if (!empty($_POST['date'])) {
        $args['date_query'] = array(
            array(
                'after' => $_POST['date'],
                'inclusive' => true,
            ),
        );
    }

    if (!empty($_POST['pastoral'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'category',
                'field' => 'slug',
                'terms' => sanitize_title($_POST['pastoral']),
            ),
        );
    }

    $query = new WP_Query($args);

    if ($query->have_posts()):
        while ($query->have_posts()):
            $query->the_post();
            ?>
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
            <?php
        endwhile;
        wp_reset_postdata();
    else:
        echo '<p>No posts found.</p>';
    endif;

    die(); // Finaliza a requisição AJAX corretamente
}

add_action('wp_ajax_filter_posts', 'filter_posts');
add_action('wp_ajax_nopriv_filter_posts', 'filter_posts'); // Permite que usuários não logados também usem o filtro