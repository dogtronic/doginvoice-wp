<?php
/**
 * Front page section: Co robi księgowa, a co pokazuje DogInvoice
 *
 * Minimalistyczna tabela porównawcza. Na mobile wiersze składają się w bloki,
 * a nazwy kolumn pochodzą z atrybutów data-label (src/scss/_accountant.scss).
 *
 * Z $args['embedded'] to blok wewnątrz sekcji „Dlaczego Doginvoice?”
 * (nagłówek H3, bez własnych odstępów sekcji), a nie osobna sekcja.
 *
 * @package doginvoice
 */

$accountant_embedded = ! empty( $args['embedded'] );
$accountant_tag      = $accountant_embedded ? 'div' : 'section';
$accountant_heading  = $accountant_embedded ? 'h3' : 'h2';

$accountant_columns = array( 'Księgowa', 'DogInvoice' );
$accountant_rows    = array(
	array(
		'label'  => 'Co robi',
		'values' => array(
			'prowadzi księgi, rozlicza podatki i wysyła deklaracje',
			'pokazuje nowe faktury z KSeF i to, które z nich są opłacone',
		),
	),
	array(
		'label'  => 'Kiedy widzisz wynik',
		'values' => array(
			'po zamknięciu miesiąca',
			'na bieżąco, na pulpicie',
		),
	),
	array(
		'label'  => 'Jak się kontaktujecie',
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
        Co robi księgowa, a co pokazuje DogInvoice
      </<?php echo $accountant_heading; // phpcs:ignore WordPress.Security.EscapeOutput ?>>

      <table class="accountant-table" data-aos="fade-up">
        <thead>
          <tr>
            <td></td>
            <?php foreach ( $accountant_columns as $accountant_index => $accountant_column ) : ?>
              <th
                scope="col"
                class="accountant-table-col<?php echo 1 === $accountant_index ? ' accountant-table-col--brand' : ''; ?>">
                <?php echo esc_html( $accountant_column ); ?>
              </th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ( $accountant_rows as $accountant_row ) : ?>
            <tr>
              <th scope="row" class="accountant-table-label">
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
