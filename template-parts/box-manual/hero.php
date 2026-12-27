<?php

/**
 * Instrukcja Doginvoice Box: Hero
 *
 * @package doginvoice
 */
?>
<header class="box-manual-hero">
  <div class="box-manual-hero-content">
    <div class="badge badge--light">
      <span class="badge-text">Instrukcja</span>
    </div>
    <h1 class="box-manual-hero-title typography--h1">Instrukcja Doginvoice Box</h1>
    <p class="box-manual-hero-lead typography--body-xl" data-remove-orphans>
      Podłącz Box, połącz go z Wi-Fi i kontem, a potem sprawdź, co znaczą ekrany i kolory diody.
    </p>
    <div class="box-manual-hero-cta">
      <a href="#uruchomienie" class="btn" size="bg" color="green">
        <span class="btn-title">Uruchom Box</span>
      </a>
      <a href="#problemy" class="btn" size="bg" color="white">
        <span class="btn-title">Coś nie działa?</span>
      </a>
    </div>
  </div>
  <div class="box-manual-hero-media">
    <?php
    doginvoice_box_manual_image(
      'box-przod',
      'Doginvoice Box od przodu, na ekranie pulpit z wynikiem miesiąca',
      array(
        'sizes' => '(min-width: 1440px) 720px, (min-width: 1024px) 50vw, 92vw',
        'lazy'  => false,
      )
    );
    ?>
  </div>
</header>
