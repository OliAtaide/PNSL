<?php


// Usa a data de modificação do arquivo como versão, para o navegador não manter CSS/JS antigos
function pnsl_asset_version($path)
{
    return (string) filemtime(get_template_directory() . $path);
}

function enqueue_styles_and_scripts()
{
    wp_enqueue_style('pnsl-fonts', 'https://fonts.googleapis.com/css2?family=Averia+Serif+Libre:wght@400;700&family=Courier+Prime:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@300..900&display=swap', array(), null);

    // Importar Tailwind CSS
    wp_enqueue_style('tailwind-css', get_template_directory_uri() . '/src/output.css', array(), pnsl_asset_version('/src/output.css'));

    // Importar style.css localizado dentro da pasta do tema
    wp_enqueue_style('global-style', get_template_directory_uri() . '/style.css', array('tailwind-css'), pnsl_asset_version('/style.css'));

    // Importar JavaScript personalizado
    wp_enqueue_script('liturgy-script', get_template_directory_uri() . '/assets/scripts/liturgy.js', array(), pnsl_asset_version('/assets/scripts/liturgy.js'), true);

    // Buscar a cor da API e passá-la para o JavaScript
    $liturgical_color = get_liturgical_color();
    wp_localize_script('liturgy-script', 'liturgiaData', array(
        'cor' => $liturgical_color
    ));

    if (is_single()) {
        wp_enqueue_script('article-script', get_template_directory_uri() . '/assets/scripts/article.js', array(), pnsl_asset_version('/assets/scripts/article.js'), true);
    }

    // Importar script do filtro e passar a URL do AJAX
    wp_enqueue_script('filter-script', get_template_directory_uri() . '/assets/scripts/filter.js', array(), pnsl_asset_version('/assets/scripts/filter.js'), true);
    wp_localize_script('filter-script', 'ajaxConfig', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('filter_posts_nonce'),
    ));
}

add_action('wp_enqueue_scripts', 'enqueue_styles_and_scripts');

function enqueue_swiper(): void
{
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js');

    if (is_page_template('templates/media.php')) {
        wp_enqueue_script('media-script', get_template_directory_uri() . '/assets/scripts/media.js', array('swiper-js'), pnsl_asset_version('/assets/scripts/media.js'), true);
    }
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

// Campos das matérias, dos álbuns e dos eventos. Ficam no código para acompanhar o tema em qualquer instalação.
function pnsl_register_fields()
{
    acf_add_local_field_group(array(
        'key' => 'group_pnsl_materia',
        'title' => 'Vídeo da matéria',
        'fields' => array(
            array(
                'key' => 'field_pnsl_video',
                'label' => 'Vídeo',
                'name' => 'video',
                'type' => 'oembed',
                'instructions' => 'Opcional. Cole o link do vídeo (ex.: YouTube).',
            ),
        ),
        'location' => array(
            array(
                array('param' => 'post_type', 'operator' => '==', 'value' => 'post'),
            ),
        ),
    ));

    acf_add_local_field_group(array(
        'key' => 'group_pnsl_album',
        'title' => 'Dados do álbum',
        'fields' => array(
            array(
                'key' => 'field_pnsl_album_data',
                'label' => 'Data do evento',
                'name' => 'data_evento',
                'type' => 'date_picker',
                'required' => 1,
                'display_format' => 'd/m/Y',
                'return_format' => 'd-m-Y',
            ),
            array(
                'key' => 'field_pnsl_album_link',
                'label' => 'Link do Google Drive',
                'name' => 'link_drive',
                'type' => 'url',
                'required' => 1,
                'instructions' => 'Confira no Drive se a pasta está aberta para "Qualquer pessoa com o link".',
            ),
        ),
        'location' => array(
            array(
                array('param' => 'post_type', 'operator' => '==', 'value' => 'album'),
            ),
        ),
    ));

    acf_add_local_field_group(array(
        'key' => 'group_pnsl_evento',
        'title' => 'Dados do evento',
        'fields' => array(
            array(
                'key' => 'field_pnsl_evento_data',
                'label' => 'Data',
                'name' => 'data_evento',
                'type' => 'date_picker',
                'required' => 1,
                'display_format' => 'd/m/Y',
                'return_format' => 'd-m-Y',
                'instructions' => 'O evento sai da página no dia seguinte a esta data.',
            ),
            array(
                'key' => 'field_pnsl_evento_hora',
                'label' => 'Horário',
                'name' => 'hora_evento',
                'type' => 'time_picker',
                'required' => 1,
                'display_format' => 'H:i',
                'return_format' => 'H:i',
            ),
            array(
                'key' => 'field_pnsl_evento_local',
                'label' => 'Local',
                'name' => 'local_evento',
                'type' => 'text',
                'required' => 1,
            ),
        ),
        'location' => array(
            array(
                array('param' => 'post_type', 'operator' => '==', 'value' => 'evento'),
            ),
        ),
    ));
}
add_action('acf/init', 'pnsl_register_fields'); // Só dispara se o plugin ACF estiver ativo

// Álbuns da página Mídia. Não têm página própria: cada um leva direto ao Google Drive.
function pnsl_register_album_post_type()
{
    register_post_type('album', array(
        'labels' => array(
            'name' => 'Álbuns',
            'singular_name' => 'Álbum',
            'add_new' => 'Adicionar álbum',
            'add_new_item' => 'Adicionar álbum',
            'edit_item' => 'Editar álbum',
            'new_item' => 'Novo álbum',
            'search_items' => 'Buscar álbuns',
            'not_found' => 'Nenhum álbum encontrado.',
            'featured_image' => 'Imagem de capa',
            'set_featured_image' => 'Definir imagem de capa',
            'remove_featured_image' => 'Remover imagem de capa',
            'use_featured_image' => 'Usar como imagem de capa',
        ),
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => array('title', 'thumbnail'),
    ));
}
add_action('init', 'pnsl_register_album_post_type');

// Eventos da página Eventos. Também não têm página própria.
function pnsl_register_event_post_type()
{
    register_post_type('evento', array(
        'labels' => array(
            'name' => 'Eventos',
            'singular_name' => 'Evento',
            'add_new' => 'Adicionar evento',
            'add_new_item' => 'Adicionar evento',
            'edit_item' => 'Editar evento',
            'new_item' => 'Novo evento',
            'search_items' => 'Buscar eventos',
            'not_found' => 'Nenhum evento encontrado.',
            'featured_image' => 'Imagem do evento',
            'set_featured_image' => 'Definir imagem do evento',
            'remove_featured_image' => 'Remover imagem do evento',
            'use_featured_image' => 'Usar como imagem do evento',
        ),
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'thumbnail'),
    ));
}
add_action('init', 'pnsl_register_event_post_type');

function get_liturgical_color()
{
    $cached = get_transient('liturgical_color_v3');
    if ($cached !== false) {
        return $cached;
    }

    $color = '';
    $response = wp_remote_get('https://liturgia.up.railway.app/v3/');

    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $data = json_decode(wp_remote_retrieve_body($response), true);
        $celebrations = isset($data['celebracoes']) && is_array($data['celebracoes']) ? $data['celebracoes'] : array();

        // Usa a celebração principal; se nenhuma estiver marcada, usa a primeira com cor
        foreach ($celebrations as $celebration) {
            if (empty($celebration['cor']) || !is_string($celebration['cor'])) {
                continue;
            }
            if (!empty($celebration['principal'])) {
                $color = $celebration['cor'];
                break;
            }
            if ($color === '') {
                $color = $celebration['cor'];
            }
        }
    }

    // Falhas também ficam em cache (por menos tempo) para não repetir a requisição a cada página.
    // Com valor vazio, vale a cor padrão definida em style.scss.
    set_transient('liturgical_color_v3', $color, $color !== '' ? HOUR_IN_SECONDS : 5 * MINUTE_IN_SECONDS);

    return $color;
}

// Dados de contato usados no rodapé e na página Contato
function pnsl_contact()
{
    return array(
        'street' => 'Travessa Aprigio Alves, 738 - Areia Preta',
        'city' => 'Natal - RN / 59014-055',
        'phones' => array('(84)3615-2860', '(84)99631-0213'),
        'email' => 'pnslnatal.pascom@gmail.com',
    );
}

function pnsl_is_default_category($category)
{
    return in_array($category->slug, array('uncategorized', 'sem-categoria'), true);
}

// Pastoral responsável pela matéria (categoria); sem categoria definida, é a PASCOM
function pnsl_post_pastoral()
{
    foreach (get_the_category() as $category) {
        if (!pnsl_is_default_category($category)) {
            return $category->name;
        }
    }
    return 'PASCOM';
}

// Devolve a data (AAAA-MM-DD) se for válida, ou uma string vazia
function pnsl_valid_date($value)
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $value : '';
}

// Lê e valida os filtros da página Atualizações, vindos de $_GET ou $_POST
function pnsl_updates_filters($source)
{
    $filters = array();
    foreach (array('titulo', 'data', 'pastoral') as $key) {
        $filters[$key] = isset($source[$key]) && is_string($source[$key]) ? sanitize_text_field(wp_unslash($source[$key])) : '';
    }

    $filters['data'] = pnsl_valid_date($filters['data']);
    $filters['pastoral'] = sanitize_title($filters['pastoral']);

    return $filters;
}

// Filtros da página Mídia
function pnsl_album_filters($source)
{
    $filters = array();
    foreach (array('evento', 'data') as $key) {
        $filters[$key] = isset($source[$key]) && is_string($source[$key]) ? sanitize_text_field(wp_unslash($source[$key])) : '';
    }
    $filters['data'] = pnsl_valid_date($filters['data']);

    return $filters;
}

// Álbuns do evento mais recente para o mais antigo. A busca alcança também os que não cabem no carrossel.
function pnsl_album_query_args($filters)
{
    $args = array(
        'post_type' => 'album',
        'post_status' => 'publish',
        'posts_per_page' => 24,
        'no_found_rows' => true,
        'meta_key' => 'data_evento',
        'orderby' => array('meta_value' => 'DESC', 'ID' => 'DESC'),
    );

    if ($filters['evento'] !== '') {
        $args['s'] = $filters['evento'];
    }
    if ($filters['data'] !== '') {
        // O ACF grava a data como AAAAMMDD
        $args['meta_query'] = array(
            array('key' => 'data_evento', 'value' => str_replace('-', '', $filters['data']), 'compare' => '>='),
        );
    }

    return $args;
}

// Eventos de hoje em diante, do mais próximo ao mais distante
function pnsl_event_query_args()
{
    // Fuso de Natal, qualquer que seja o fuso configurado no WordPress,
    // para o evento de hoje não sumir antes da meia-noite
    $today = new DateTime('now', new DateTimeZone('America/Fortaleza'));

    return array(
        'post_type' => 'evento',
        'post_status' => 'publish',
        'posts_per_page' => 100,
        'no_found_rows' => true,
        'meta_query' => array(
            'dia' => array('key' => 'data_evento', 'value' => $today->format('Ymd'), 'compare' => '>='),
            'hora' => array('key' => 'hora_evento', 'compare' => 'EXISTS'),
        ),
        'orderby' => array('dia' => 'ASC', 'hora' => 'ASC'),
    );
}

function pnsl_updates_query_args($filters, $paged)
{
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 9,
        'paged' => $paged,
        'ignore_sticky_posts' => true,
    );

    if ($filters['titulo'] !== '') {
        $args['s'] = $filters['titulo'];
    }
    if ($filters['data'] !== '') {
        $args['date_query'] = array(array('after' => $filters['data'], 'inclusive' => true));
    }
    if ($filters['pastoral'] !== '') {
        $args['category_name'] = $filters['pastoral'];
    }

    return $args;
}

function filter_posts()
{
    check_ajax_referer('filter_posts_nonce', 'nonce');

    get_template_part('parts/updates-results', null, array(
        'filters' => pnsl_updates_filters($_POST),
        'paged' => 1,
    ));

    die(); // Finaliza a requisição AJAX corretamente
}

add_action('wp_ajax_filter_posts', 'filter_posts');
add_action('wp_ajax_nopriv_filter_posts', 'filter_posts'); // Permite que usuários não logados também usem o filtro