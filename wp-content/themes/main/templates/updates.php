<?php /* Template Name: Atualizações */

$filters = pnsl_updates_filters($_GET);
$paged = max(1, (int) get_query_var('paged'));
$pastorais = array_filter(get_categories(), function ($category) {
    return !pnsl_is_default_category($category);
});

get_header();
?>

<main class="page-shell">
  <?php get_template_part('parts/page-banner'); ?>

  <div class="page-card">
    <h2 class="section-title lg:-ml-[34px]">Filtro de busca</h2>
    <form id="filter-form" class="updates-filter lg:-ml-[34px]" action="<?php echo esc_url(home_url('/atualizacoes/')); ?>" method="get">
      <input class="updates-filter-name" type="text" name="titulo" value="<?php echo esc_attr($filters['titulo']); ?>" placeholder="Nome da matéria" aria-label="Nome da matéria">
      <input type="date" name="data" value="<?php echo esc_attr($filters['data']); ?>" aria-label="Publicadas a partir de" title="Publicadas a partir de">
      <select name="pastoral" aria-label="Pastoral">
        <option value="">PASTORAL</option>
        <?php foreach ($pastorais as $pastoral): ?>
          <option value="<?php echo esc_attr($pastoral->slug); ?>" <?php selected($filters['pastoral'], $pastoral->slug); ?>><?php echo esc_html($pastoral->name); ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">BUSCAR</button>
    </form>

    <h1 class="section-title mt-12 pb-2 border-b border-black">Últimas atualizações</h1>
    <div id="posts-container" aria-live="polite">
      <?php get_template_part('parts/updates-results', null, array('filters' => $filters, 'paged' => $paged)); ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>
