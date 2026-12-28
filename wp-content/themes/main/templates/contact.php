<?php /* Template Name: Contato */

$contact = pnsl_contact();
$map_query = rawurlencode('Paróquia Nossa Senhora de Lourdes, ' . $contact['street'] . ', ' . $contact['city']);

get_header();
the_post();
?>

<main class="page-shell">
  <?php get_template_part('parts/page-banner'); ?>

  <div class="page-card">
    <h1 class="section-title pb-2 border-b border-black"><?php the_title(); ?></h1>

    <div class="flex flex-col lg:flex-row gap-8 py-8">
      <dl class="contact-list lg:w-[340px] shrink-0">
        <dt>Endereço</dt>
        <dd>
          <?php echo esc_html($contact['street']); ?><br>
          <?php echo esc_html($contact['city']); ?>
        </dd>
        <dt>Telefones</dt>
        <?php foreach ($contact['phones'] as $phone): ?>
          <dd><a href="<?php echo esc_url('tel:+55' . preg_replace('/\D/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></dd>
        <?php endforeach; ?>
        <dt>E-mail</dt>
        <dd><a href="<?php echo esc_url('mailto:' . $contact['email']); ?>"><?php echo esc_html($contact['email']); ?></a></dd>
      </dl>

      <div class="flex-1 min-w-0">
        <iframe class="contact-map" title="Mapa da paróquia" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen
          src="<?php echo esc_url('https://www.google.com/maps?q=' . $map_query . '&hl=pt-BR&z=16&output=embed'); ?>"></iframe>
        <a class="inline-block mt-3 text-navy underline" target="_blank" rel="noopener"
          href="<?php echo esc_url('https://www.google.com/maps/search/?api=1&query=' . $map_query); ?>">Abrir no Google Maps</a>
      </div>
    </div>

    <?php // Texto opcional digitado no editor da página (ex.: horários) ?>
    <?php if (trim(get_the_content()) !== ''): ?>
      <div class="article-body page-text"><?php the_content(); ?></div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
