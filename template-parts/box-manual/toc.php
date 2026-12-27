<?php

/**
 * Instrukcja Doginvoice Box: Spis treści
 *
 * @package doginvoice
 */
?>
<?php
// Lista jest w kodzie dwa razy: rozwijana na telefonie i stała na dużym ekranie
// (widać zawsze jedną). Dzięki temu spis działa bez JavaScriptu. Klasy .blog-toc
// i .blog-toc-panel są potrzebne skryptom post-toc.js i header.js.
$toc_list = '<ol class="box-manual-toc-list">';
foreach (doginvoice_box_manual_sections() as $section_id => $section_title) {
  $toc_list .= '<li><a href="#' . esc_attr($section_id) . '">' . esc_html($section_title) . '</a></li>';
}
$toc_list .= '</ol>';
?>
<nav class="blog-toc box-manual-toc" aria-label="Spis treści">
  <details class="blog-toc-panel box-manual-toc-mobile">
    <summary class="box-manual-toc-label">Spis treści</summary>
    <?php echo $toc_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </details>
  <div class="box-manual-toc-desktop">
    <p class="box-manual-toc-label">Spis treści</p>
    <?php echo $toc_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </div>
</nav>
