<?php
/**
 * Front page section: Co robi księgowa, a co pokazuje DogInvoice
 *
 * Nad tabelą diagram „Twój miesiąc” (.acc-month): dwa tory na osi dni.
 * Na torze DogInvoice faktury z KSeF pojawiają się dzień po dniu i dostają
 * znaczek „opłacona”, na torze księgowej wynik jest dopiero po zamknięciu
 * miesiąca, a między torami przechodzi link do folderu z całym miesiącem.
 * Diagram to ilustracja (aria-hidden); treść dla czytników ekranu jest
 * w tabeli pod nim. Animację robi CSS (src/scss/_accountant.scss), pauzę
 * poza ekranem src/js/offer-scenes.js.
 *
 * Tabela: na mobile wiersze składają się w bloki, a nazwy kolumn pochodzą
 * z atrybutów data-label.
 *
 * Z $args['embedded'] to blok wewnątrz sekcji „Dlaczego Doginvoice?”
 * (nagłówek H3, bez własnych odstępów sekcji), a nie osobna sekcja.
 *
 * @package doginvoice
 */

$accountant_embedded = ! empty( $args['embedded'] );
$accountant_tag      = $accountant_embedded ? 'div' : 'section';
$accountant_heading  = $accountant_embedded ? 'h3' : 'h2';

// Ikony (24 × 24, kreska w kolorze tekstu).
$accountant_icons = array(
	'doc'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" /><path d="M14 3v5h5M9 13h6M9 17h4" />',
	'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5" />',
	'folder'    => '<path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H9l2 2.5h7.5A2.5 2.5 0 0 1 21 10v7.5a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 17.5z" />',
	'link'      => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1" /><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1" />',
	'calc'      => '<rect x="5" y="3" width="14" height="18" rx="2" /><path d="M8.5 7h7M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01M8.5 15h.01M12 15h.01M15.5 15v2.5" />',
	'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2" /><path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7M3 12.5h18" />',
	'clock'     => '<circle cx="12" cy="12" r="8.5" /><path d="M12 7.5V12l3 2" />',
	'send'      => '<path d="m21 3-9.5 9.5M21 3l-6.5 18-3-8.5L3 9.5z" />',
);

$accountant_icon = static function ( $name ) use ( $accountant_icons ) {
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $accountant_icons[ $name ] . '</svg>';
};

// Pozycja na osi miesiąca (0–1) dla dnia 1–31, jako tekst do zmiennej CSS.
$accountant_at = static function ( $day ) {
	return number_format( $day / 31, 3, '.', '' );
};

// Diagram: dzień wpłynięcia faktury z KSeF i dzień jej opłacenia (0 = jeszcze nieopłacona).
$accountant_invoices = array(
	array( 3, 8 ),
	array( 6, 12 ),
	array( 9, 0 ),
	array( 12, 17 ),
	array( 15, 20 ),
	array( 18, 0 ),
	array( 22, 26 ),
	array( 25, 0 ),
	array( 29, 0 ),
);
$accountant_scale = array( 1, 8, 15, 22, 31 );

$accountant_columns = array( 'Księgowa', 'Doginvoice' );
$accountant_rows    = array(
	array(
		'label'  => 'Co robi',
		'icon'   => 'briefcase',
		'values' => array(
			'prowadzi księgi, rozlicza podatki i wysyła deklaracje',
			'pokazuje nowe faktury z KSeF i to, które z nich są opłacone',
		),
	),
	array(
		'label'  => 'Kiedy widzisz wynik',
		'icon'   => 'clock',
		'values' => array(
			'po zamknięciu miesiąca',
			'na bieżąco, na pulpicie',
		),
	),
	array(
		'label'  => 'Jak się kontaktujecie',
		'icon'   => 'send',
		'values' => array(
			'wysyłasz jej dokumenty',
			'na koniec miesiąca wysyłasz jej link do folderu z całym miesiącem',
		),
	),
);
?>
    <!-- ===== KSIĘGOWA A DOGINVOICE ===== -->
    <<?php echo $accountant_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- stała nazwa znacznika. ?>
      id="accountant"
      class="accountant<?php echo $accountant_embedded ? ' accountant--embedded' : ' max-width'; ?>"
      <?php echo $accountant_embedded ? 'role="group"' : ''; ?>
      aria-labelledby="accountant-title">
      <<?php echo $accountant_heading; // phpcs:ignore WordPress.Security.EscapeOutput ?>
        id="accountant-title"
        class="accountant-title typography--h3"
        data-remove-orphans
        data-aos="fade-up">
        Co robi księgowa, a co pokazuje Doginvoice
      </<?php echo $accountant_heading; // phpcs:ignore WordPress.Security.EscapeOutput ?>>

      <?php // phpcs:disable WordPress.Security.EscapeOutput -- ikony to stały kod SVG z tablicy wyżej. ?>
      <div class="acc-month" aria-hidden="true" data-aos="fade-up">
        <i class="acc-month-blob acc-month-blob--a"></i>
        <i class="acc-month-blob acc-month-blob--b"></i>

        <div class="acc-month-grid">
          <span class="acc-month-name">Twój miesiąc</span>
          <div class="acc-scale">
            <?php foreach ( $accountant_scale as $accountant_day ) : ?>
              <span class="acc-scale-tick" style="--at: <?php echo esc_attr( $accountant_at( $accountant_day ) ); ?>"><?php echo esc_html( $accountant_day ); ?></span>
            <?php endforeach; ?>
          </div>

          <div class="acc-who acc-who--brand">
            <img class="acc-who-sign" src="<?php echo esc_url( doginvoice_asset_url( '/src/assets/images/favicon.svg' ) ); ?>" alt="" width="40" height="40" loading="lazy" />
            <span class="acc-who-body">
              <b class="acc-who-name">Doginvoice</b>
              <small class="acc-who-meta">na bieżąco, na pulpicie</small>
            </span>
          </div>

          <div class="acc-track acc-track--brand">
            <i class="acc-track-line"></i>
            <i class="acc-track-fill"></i>
            <i class="acc-cursor"></i>
            <?php foreach ( $accountant_invoices as $accountant_invoice ) : ?>
              <?php
              $accountant_style = '--at: ' . $accountant_at( $accountant_invoice[0] );
              if ( $accountant_invoice[1] ) {
                $accountant_style .= '; --pt: ' . $accountant_at( $accountant_invoice[1] );
              }
              ?>
              <span class="acc-event" style="<?php echo esc_attr( $accountant_style ); ?>">
                <span class="acc-event-tile"><?php echo $accountant_icon( 'doc' ); ?></span>
                <?php if ( $accountant_invoice[1] ) : ?>
                  <span class="acc-event-paid"><?php echo $accountant_icon( 'check' ); ?></span>
                <?php endif; ?>
              </span>
            <?php endforeach; ?>
          </div>

          <div class="acc-handoff">
            <i class="acc-handoff-line"></i>
            <span class="acc-handoff-chip">
              <span class="acc-tile acc-tile--solid"><?php echo $accountant_icon( 'folder' ); ?></span>
              <span class="acc-handoff-body">
                <b>Grudzień 2026</b>
                <small><?php echo $accountant_icon( 'link' ); ?>link do folderu z całym miesiącem</small>
              </span>
            </span>
          </div>

          <div class="acc-who acc-who--accountant">
            <span class="acc-tile acc-tile--grey"><?php echo $accountant_icon( 'calc' ); ?></span>
            <span class="acc-who-body">
              <b class="acc-who-name">Księgowa</b>
              <small class="acc-who-meta">po zamknięciu miesiąca</small>
            </span>
          </div>

          <div class="acc-track acc-track--accountant">
            <i class="acc-track-line"></i>
            <span class="acc-track-note">czeka na dokumenty z całego miesiąca</span>
            <span class="acc-milestone">
              <?php echo $accountant_icon( 'calc' ); ?>
              Księgi, podatki, deklaracje
            </span>
          </div>
        </div>

        <div class="acc-legend">
          <span class="acc-legend-item"><span class="acc-event-tile"><?php echo $accountant_icon( 'doc' ); ?></span>nowa faktura z KSeF</span>
          <span class="acc-legend-item"><span class="acc-event-paid"><?php echo $accountant_icon( 'check' ); ?></span>opłacona</span>
        </div>
      </div>
      <?php // phpcs:enable WordPress.Security.EscapeOutput ?>

      <table class="accountant-table" data-aos="fade-up">
        <thead>
          <tr>
            <td></td>
            <?php foreach ( $accountant_columns as $accountant_index => $accountant_column ) : ?>
              <th
                scope="col"
                class="accountant-table-col<?php echo 1 === $accountant_index ? ' accountant-table-col--brand' : ''; ?>">
                <?php if ( 1 === $accountant_index ) : ?>
                  <img
                    class="accountant-table-logo"
                    src="<?php echo esc_url( doginvoice_asset_url( '/src/assets/images/logo.svg' ) ); ?>"
                    alt="<?php echo esc_attr( $accountant_column ); ?>"
                    width="186"
                    height="31"
                    loading="lazy" />
                <?php else : ?>
                  <?php echo esc_html( $accountant_column ); ?>
                <?php endif; ?>
              </th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ( $accountant_rows as $accountant_row ) : ?>
            <tr>
              <th scope="row" class="accountant-table-label">
                <span class="accountant-table-label-icon"><?php echo $accountant_icon( $accountant_row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                <?php echo esc_html( $accountant_row['label'] ); ?>
              </th>
              <?php foreach ( $accountant_row['values'] as $accountant_index => $accountant_value ) : ?>
                <td
                  class="accountant-table-cell<?php echo 1 === $accountant_index ? ' accountant-table-cell--brand' : ''; ?>"
                  data-label="<?php echo esc_attr( $accountant_columns[ $accountant_index ] ); ?>">
                  <?php echo esc_html( $accountant_value ); ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </<?php echo $accountant_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
