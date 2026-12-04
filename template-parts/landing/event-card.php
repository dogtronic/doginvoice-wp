<?php
/**
 * Landing: karta webinaru w hero („bilet”): data, godzina, odliczanie i prowadzący.
 * Dane z doginvoice_landing_event() (inc/landing.php), licznik odświeża
 * src/js/landing-countdown.js.
 *
 * @package doginvoice
 */

$lp_event = $args['event'];
$lp_now   = time();
$lp_start = $lp_event['start']->getTimestamp();
$lp_end   = $lp_event['end']->getTimestamp();

// Pierwszy stan licznika liczy serwer, żeby przed startem skryptu nie było zer.
$lp_left  = max( 0, $lp_start - $lp_now );
$lp_units = array(
	'days'    => array( intdiv( $lp_left, 86400 ), 'dni' ),
	'hours'   => array( intdiv( $lp_left % 86400, 3600 ), 'godz.' ),
	'minutes' => array( intdiv( $lp_left % 3600, 60 ), 'min' ),
	'seconds' => array( $lp_left % 60, 'sek.' ),
);

if ( $lp_now < $lp_start ) {
	$lp_state = 'upcoming';
} elseif ( $lp_now < $lp_end ) {
	$lp_state = 'live';
} else {
	$lp_state = 'ended';
}

$lp_meta = array_filter( array( $lp_event['duration'] . ' min', $lp_event['format'] ) );
?>
        <aside
          class="lp-ticket lp-ticket--<?php echo esc_attr( $lp_state ); ?>"
          aria-label="Termin webinaru"
          data-lp-countdown
          data-start="<?php echo esc_attr( $lp_event['start']->format( 'c' ) ); ?>"
          data-end="<?php echo esc_attr( $lp_event['end']->format( 'c' ) ); ?>"
          data-aos="fade-up">
          <div class="lp-ticket-main">
            <span class="lp-ticket-live">
              <i aria-hidden="true"></i>
              <span class="lp-ticket-live-text" data-lp-countdown-label>
                <?php echo esc_html( 'live' === $lp_state ? 'Trwa teraz' : 'Webinar na żywo' ); ?>
              </span>
            </span>

            <p class="lp-ticket-when">
              <time datetime="<?php echo esc_attr( $lp_event['start']->format( 'c' ) ); ?>">
                <span class="lp-ticket-day"><?php echo esc_html( $lp_event['day'] ); ?></span>
                <span class="lp-ticket-date">
                  <span class="lp-ticket-month"><?php echo esc_html( $lp_event['month'] ); ?></span>
                  <span class="lp-ticket-weekday"><?php echo esc_html( $lp_event['weekday'] ); ?></span>
                </span>
                <span class="lp-ticket-time"><?php echo esc_html( $lp_event['time'] ); ?></span>
              </time>
            </p>

            <p class="lp-ticket-meta"><?php echo esc_html( implode( ' · ', $lp_meta ) ); ?></p>

            <?php if ( $lp_event['host_name'] ) : ?>
              <div class="lp-ticket-host">
                <?php if ( ! empty( $lp_event['host_photo']['ID'] ) ) : ?>
                  <?php
                  echo wp_get_attachment_image(
                    $lp_event['host_photo']['ID'],
                    'thumbnail',
                    false,
                    array(
                      'class'   => 'lp-ticket-host-photo',
                      'alt'     => '',
                      'loading' => 'eager',
                    )
                  );
                  ?>
                <?php endif; ?>
                <span class="lp-ticket-host-text">
                  <span class="lp-ticket-host-label">Prowadzi</span>
                  <span class="lp-ticket-host-name">
                    <?php echo esc_html( $lp_event['host_name'] ); ?><?php echo $lp_event['host_role'] ? '<span class="lp-ticket-host-role">, ' . esc_html( $lp_event['host_role'] ) . '</span>' : ''; ?>
                  </span>
                </span>
              </div>
            <?php endif; ?>
          </div>

          <div class="lp-ticket-stub">
            <?php if ( 'upcoming' === $lp_state ) : ?>
              <div class="lp-ticket-countdown" role="timer" aria-label="Do startu webinaru">
                <?php foreach ( $lp_units as $lp_unit => $lp_unit_data ) : ?>
                  <span class="lp-ticket-unit">
                    <b data-lp-countdown-<?php echo esc_attr( $lp_unit ); ?>><?php echo esc_html( str_pad( (string) $lp_unit_data[0], 2, '0', STR_PAD_LEFT ) ); ?></b>
                    <small><?php echo esc_html( $lp_unit_data[1] ); ?></small>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <?php if ( 'ended' !== $lp_state ) : ?>
              <a class="lp-ticket-calendar no-hover-effect" href="<?php echo esc_url( $lp_event['calendar'] ); ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M3 10h18M8 3v4M16 3v4M12 13v5M9.5 15.5h5" /></svg>
                Dodaj do kalendarza
              </a>
            <?php else : ?>
              <p class="lp-ticket-ended">Webinar już się odbył</p>
            <?php endif; ?>
          </div>
        </aside>
