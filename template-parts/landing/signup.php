<?php
/**
 * Landing: formularz zapisu na webinar (Contact Form 7).
 *
 * Po lewej ciemny panel z terminem, po prawej formularz. Po udanym zapisie
 * src/js/landing-signup.js chowa formularz, pokazuje podziękowanie
 * i wysyła zdarzenie Webinar_Registration. Zapis, mail do uczestnika
 * i przypomnienie: inc/landing-signup.php.
 *
 * @package doginvoice
 */

$lp_section = $args['section'];
$lp_form    = trim( (string) ( $lp_section['form'] ?? '' ) );

if ( ! $lp_form ) {
	return;
}

$lp_event         = doginvoice_landing_event();
$lp_success_title = trim( (string) ( $lp_section['success_title'] ?? '' ) );
$lp_success_text  = trim( (string) ( $lp_section['success_text'] ?? '' ) );
$lp_badge         = trim( (string) ( $lp_section['badge'] ?? '' ) );
$lp_title         = trim( (string) ( $lp_section['title'] ?? '' ) );
$lp_description   = trim( (string) ( $lp_section['description'] ?? '' ) );
// Box w podziękowaniu: tylko w przedsprzedaży (inc/landing-signup.php).
$lp_box = doginvoice_signup_box_promo( get_the_ID(), 'web', 'podziekowanie' );

$lp_icon = static function ( $path ) {
	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
};
?>
    <!-- ===== LANDING: FORMULARZ ZAPISU ===== -->
    <section id="zapis" class="lp-section lp-section--signup max-width" aria-labelledby="zapis-title">
      <div class="lp-signup" data-lp-signup data-landing-title="<?php echo esc_attr( $lp_event ? $lp_event['title'] : get_the_title() ); ?>" data-aos="fade-up">
        <div class="lp-signup-info">
          <?php if ( $lp_badge ) : ?>
            <div class="badge badge--green">
              <span class="badge-text"><?php echo esc_html( $lp_badge ); ?></span>
            </div>
          <?php endif; ?>
          <h2 id="zapis-title" class="lp-signup-title typography--h3" data-remove-orphans>
            <?php echo esc_html( $lp_title ? $lp_title : 'Zapisz się na webinar' ); ?>
          </h2>
          <?php if ( $lp_description ) : ?>
            <p class="lp-signup-description typography--body-lg" data-remove-orphans><?php echo esc_html( $lp_description ); ?></p>
          <?php endif; ?>

          <?php if ( $lp_event ) : ?>
            <?php // phpcs:disable WordPress.Security.EscapeOutput -- ikony to stały kod SVG. ?>
            <ul class="lp-signup-facts">
              <li>
                <?php echo $lp_icon( '<rect x="3" y="5" width="18" height="16" rx="2" /><path d="M3 10h18M8 3v4M16 3v4" />' ); ?>
                <span><?php echo esc_html( $lp_event['day'] . ' ' . $lp_event['month'] . ', ' . $lp_event['weekday'] ); ?></span>
              </li>
              <li>
                <?php echo $lp_icon( '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />' ); ?>
                <span><?php echo esc_html( 'godz. ' . $lp_event['time'] . ' · ' . $lp_event['duration'] . ' min' ); ?></span>
              </li>
              <?php if ( $lp_event['format'] ) : ?>
                <li>
                  <?php echo $lp_icon( '<rect x="3" y="4" width="18" height="13" rx="2" /><path d="M8 21h8M12 17v4" />' ); ?>
                  <span><?php echo esc_html( $lp_event['format'] ); ?></span>
                </li>
              <?php endif; ?>
            </ul>
            <?php // phpcs:enable ?>
          <?php endif; ?>
        </div>

        <div class="lp-signup-form">
          <div class="lp-signup-form-body" data-lp-signup-form>
            <?php echo do_shortcode( $lp_form ); // phpcs:ignore WordPress.Security.EscapeOutput -- kod formularza CF7. ?>
          </div>

          <div class="lp-signup-success" data-lp-signup-success hidden tabindex="-1">
            <span class="lp-signup-success-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5" /></svg>
            </span>
            <h3 class="lp-signup-success-title typography--h4"><?php echo esc_html( $lp_success_title ? $lp_success_title : 'Gotowe, do zobaczenia!' ); ?></h3>
            <?php if ( $lp_success_text ) : ?>
              <p class="lp-signup-success-text typography--body-md"><?php echo esc_html( $lp_success_text ); ?></p>
            <?php endif; ?>
            <?php if ( $lp_event ) : ?>
              <div class="lp-signup-success-actions">
                <a class="btn" size="bg" color="green" href="<?php echo esc_url( $lp_event['calendar'] ); ?>" target="_blank" rel="noopener">
                  <span class="btn-title">Dodaj do kalendarza</span>
                </a>
                <?php if ( $lp_event['join_url'] ) : ?>
                  <a class="lp-signup-success-link" href="<?php echo esc_url( $lp_event['join_url'] ); ?>" target="_blank" rel="noopener">Otwórz pokój webinaru</a>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <?php if ( $lp_box ) : ?>
              <a class="lp-signup-box no-hover-effect" href="<?php echo esc_url( $lp_box['url'] ); ?>">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/src/assets/images/box/box-wyciety-360.webp' ); ?>" alt="" width="360" height="264" loading="lazy" />
                <span class="lp-signup-box-body">
                  <span class="lp-signup-box-label">Czekając na webinar</span>
                  <strong class="lp-signup-box-title">Doginvoice Box: Twoje finanse na biurku</strong>
                  <span class="lp-signup-box-text">
                    Wpłaty, faktury z KSeF i terminy na żywo. W przedsprzedaży
                    <b><?php echo esc_html( $lp_box['price'] ); ?> zł</b> <s><?php echo esc_html( $lp_box['price_normal'] ); ?> zł</s>
                    do <?php echo esc_html( $lp_box['until'] ); ?>
                  </span>
                  <span class="lp-signup-box-link">Zobacz Box →</span>
                </span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
