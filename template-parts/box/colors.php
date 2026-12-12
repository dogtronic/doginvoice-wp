<?php

/**
 * Doginvoice Box: Kolory obudowy
 *
 * Każdy kolor to kafelek z rysunkiem konturowym Boxa w tym kolorze
 * (05-przod-kontur-prosty.svg jako maska w CSS, .box-color-drawing).
 * Zdjęcia kolorowych Boxów leżą w src/assets/images/box/colors/,
 * ale sekcja ich nie używa (decyzja Marka z 12.12.2026: ilustracje).
 *
 * @package doginvoice
 */

// 'hex' to kolor próbki i tła kafelka, 'line' — linia rysunku (ciemniejsza
// tam, gdzie sam kolor byłby na jasnym tle za słabo widoczny).
$colors = array(
  array( 'name' => 'Zielony', 'hex' => '#4fd15f', 'line' => '#2fae63' ),
  array( 'name' => 'Czarny', 'hex' => '#171717', 'line' => '#171717' ),
  array( 'name' => 'Biały', 'hex' => '#ffffff', 'line' => '#b5b2a4' ),
  array( 'name' => 'Czerwony', 'hex' => '#e5383b', 'line' => '#e5383b' ),
  array( 'name' => 'Żółty', 'hex' => '#f5c518', 'line' => '#d9a800' ),
  array( 'name' => 'Niebieski', 'hex' => '#2f6fed', 'line' => '#2f6fed' ),
);
?>
<!-- ===== KOLORY ===== -->
<section id="kolory" class="box-colors max-width" aria-labelledby="box-colors-title">
  <header class="box-head">
    <div class="badge badge--light" data-aos="fade-up">
      <span class="badge-text">Kolory</span>
    </div>
    <h2 id="box-colors-title" class="box-head-title typography--h2" data-aos="fade-up" data-remove-orphans>
      Sześć kolorów. Wybierz swój.
    </h2>
    <p class="box-head-description typography--body-xl" data-aos="fade-up" data-remove-orphans>
      Doginvoice Box zamówisz w kolorze, który pasuje do Twojego biurka.
    </p>
  </header>

  <ul class="box-colors-grid">
    <?php
    $i = 0;
    foreach ( $colors as $color ) :
      ?>
      <li class="box-card box-color" style="--box-color: <?php echo esc_attr( $color['hex'] ); ?>; --box-color-line: <?php echo esc_attr( $color['line'] ); ?>" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( 50 + 50 * ( $i++ % 3 ) ); ?>">
        <div class="box-card-pic box-color-pic">
          <span class="box-color-drawing" aria-hidden="true"></span>
        </div>
        <h3 class="box-color-name typography--h4"><?php echo esc_html( $color['name'] ); ?></h3>
      </li>
    <?php endforeach; ?>
  </ul>

  <div class="box-colors-cta" data-aos="fade-up">
    <a href="<?php echo esc_url( $args['buy_url'] ); ?>" class="btn" size="bg" color="green" data-box-order="kolory">
      <span class="btn-title">Zamów</span>
    </a>
  </div>
</section>
