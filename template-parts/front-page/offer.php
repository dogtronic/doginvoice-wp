<?php
/**
 * Front page section: Oferta (grid)
 *
 * Ilustracje kafelków to animowane fragmenty interfejsu z offer-scene.php
 * (wcześniej animacje Lottie z src/assets/images/grid/*.json).
 *
 * @package doginvoice
 */
?>
    <?php
    $offer_badge       = get_field( 'offer_badge' );
    $offer_title       = get_field( 'offer_title' );
    $offer_description = get_field( 'offer_description' );
    $offer_items       = get_field( 'offer_items' );
    ?>
    <!-- ===== OFERTA (GRID) ===== -->
    <section id="offer" class="offer max-width" aria-labelledby="offer-head-title">
      <header class="offer-head">
        <div class="offer-head-badge badge badge--light" data-aos="fade-up">
          <span class="badge-text"><?php echo esc_html( $offer_badge ); ?></span>
        </div>
        <h2
          id="offer-head-title"
          class="offer-head-title typography--h2"
          data-aos="fade-up">
          <?php echo esc_html( $offer_title ); ?>
        </h2>
        <p
          class="offer-head-description typography--body-lg"
          data-aos="fade-up"
          data-remove-orphans>
          <?php echo esc_html( $offer_description ); ?>
        </p>
      </header>

      <ul class="offer-grid">
        <li class="offer-grid-item" data-aos="fade-up" data-aos-delay="100">
          <?php get_template_part( 'template-parts/front-page/offer-scene', null, array( 'scene' => 'ksef' ) ); ?>
          <h3 class="offer-grid-item-title typography--h4">
            <?php echo esc_html( $offer_items['item_1_title'] ); ?>
          </h3>
          <p class="offer-grid-item-description typography--body-md">
            <?php echo esc_html( $offer_items['item_1_description'] ); ?>
          </p>
        </li>

        <li class="offer-grid-item" data-aos="fade-up" data-aos-delay="100">
          <?php get_template_part( 'template-parts/front-page/offer-scene', null, array( 'scene' => 'issue' ) ); ?>
          <h3 class="offer-grid-item-title typography--h4">
            <?php echo esc_html( $offer_items['item_2_title'] ); ?>
          </h3>
          <p class="offer-grid-item-description typography--body-md">
            <?php echo esc_html( $offer_items['item_2_description'] ); ?>
          </p>
        </li>

        <li class="offer-grid-item" data-aos="fade-up" data-aos-delay="100">
          <?php get_template_part( 'template-parts/front-page/offer-scene', null, array( 'scene' => 'payments' ) ); ?>
          <h3 class="offer-grid-item-title typography--h4">
            <?php echo esc_html( $offer_items['item_3_title'] ); ?>
          </h3>
          <p class="offer-grid-item-description typography--body-md">
            <?php echo esc_html( $offer_items['item_3_description'] ); ?>
          </p>
        </li>

        <li class="offer-grid-item" data-aos="fade-up" data-aos-delay="100">
          <?php get_template_part( 'template-parts/front-page/offer-scene', null, array( 'scene' => 'analytics' ) ); ?>
          <h3 class="offer-grid-item-title typography--h4">
            <?php echo esc_html( $offer_items['item_4_title'] ); ?>
          </h3>
          <p class="offer-grid-item-description typography--body-md">
            <?php echo esc_html( $offer_items['item_4_description'] ); ?>
          </p>
        </li>
      </ul>
    </section>
