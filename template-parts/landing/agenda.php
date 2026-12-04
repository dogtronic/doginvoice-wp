<?php
/**
 * Landing: agenda, np. webinaru. Punkty 01, 02, 03 na osi czasu:
 * poziomej od tabletu, pionowej na telefonie.
 *
 * @package doginvoice
 */

$lp_section = $args['section'];
$lp_id      = $args['id'];
$lp_items   = array_values( array_filter( (array) ( $lp_section['items'] ?? array() ) ) );

if ( ! $lp_items ) {
	return;
}
?>
    <!-- ===== LANDING: AGENDA ===== -->
    <section id="<?php echo esc_attr( $lp_id ); ?>" class="lp-section max-width" aria-labelledby="<?php echo esc_attr( $lp_id ); ?>-title">
      <?php doginvoice_landing_head( $lp_section, $lp_id . '-title' ); ?>

      <ol class="lp-agenda" style="--lp-agenda-count: <?php echo esc_attr( count( $lp_items ) ); ?>">
        <?php foreach ( $lp_items as $lp_index => $lp_item ) : ?>
          <li class="lp-agenda-item" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $lp_index * 120 ); ?>">
            <span class="lp-agenda-number" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $lp_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
            <div class="lp-agenda-body">
              <?php if ( ! empty( $lp_item['time'] ) ) : ?>
                <span class="lp-agenda-time"><?php echo esc_html( $lp_item['time'] ); ?></span>
              <?php endif; ?>
              <h3 class="lp-agenda-title typography--h4" data-remove-orphans><?php echo esc_html( $lp_item['title'] ?? '' ); ?></h3>
              <?php if ( ! empty( $lp_item['description'] ) ) : ?>
                <p class="lp-agenda-description typography--body-md" data-remove-orphans>
                  <?php echo esc_html( $lp_item['description'] ); ?>
                </p>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>
