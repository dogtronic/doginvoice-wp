<?php

/**
 * Template Name: Doginvoice Box – instrukcja
 *
 * Instrukcja używania urządzenia: /box/manual/. Treść jest wpisana wprost
 * w template-parts/box-manual/*.php (bez ACF), po jednym pliku na sekcję.
 * Lista sekcji i grafiki: inc/box-manual.php. Style: src/scss/_box-manual.scss.
 * Spis treści podświetla src/js/post-toc.js (ten sam co na blogu).
 *
 * @package doginvoice
 */

get_header();
?>
<main class="box-manual max-width">
  <?php doginvoice_box_manual_breadcrumbs(); ?>
  <?php get_template_part('template-parts/box-manual/hero'); ?>

  <div class="box-manual-layout">
    <?php get_template_part('template-parts/box-manual/toc'); ?>

    <div class="box-manual-content" data-remove-orphans>
      <?php foreach (doginvoice_box_manual_sections() as $section_id => $section_title) : ?>
        <section id="<?php echo esc_attr($section_id); ?>" class="box-manual-section" aria-labelledby="<?php echo esc_attr($section_id); ?>-tytul">
          <h2 id="<?php echo esc_attr($section_id); ?>-tytul" class="box-manual-section-title typography--h2"><?php echo esc_html($section_title); ?></h2>
          <?php get_template_part('template-parts/box-manual/' . $section_id); ?>
        </section>
      <?php endforeach; ?>

      <?php get_template_part('template-parts/box-manual/kontakt'); ?>
    </div>
  </div>
</main>
<?php
get_footer();
