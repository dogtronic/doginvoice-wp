<?php
/**
 * Animowana scenka w kafelku sekcji „Oferta”: uproszczony fragment interfejsu
 * Doginvoice pokazujący daną funkcję. Sam HTML i CSS
 * (src/scss/_offer-scenes.scss), dane są przykładowe.
 *
 * Warstwy od tyłu: kolorowe rozmyte plamy (.os-blob), rozmyta karta w tle
 * (.os-ghost), karty interfejsu (.os-card), element na wierzchu.
 * Mało tekstu: tam, gdzie treść nie jest ważna, są szare kreski (.os-line).
 * W każdej scence jest znak Doginvoice: sygnet „Di” albo pełne logo.
 *
 * Kolejność pojawiania się elementów ustawiają atrybuty:
 *   data-in="n"   element pojawia się w kroku n (1–10),
 *   data-out="n"  element znika w kroku n,
 *   data-grow="n" słupek wykresu rośnie w kroku n.
 *
 * $args['scene']: ksef | issue | payments | analytics | transfer. Scena „ocr”
 * nie jest teraz używana na stronie głównej (zastąpiła ją „issue”), ale zostaje
 * w kodzie. Scena „transfer” (numer KSeF w tytule przelewu) jest dla landingów
 * (sekcja „Obraz + tekst”, template-parts/landing/media-text.php).
 *
 * @package doginvoice
 */

$offer_scene = $args['scene'] ?? '';

// Ikony (24 × 24, kreska w kolorze tekstu).
$offer_scene_icons = array(
  'doc'    => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" /><path d="M14 3v5h5M9 13h6M9 17h4" />',
  'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" />',
  'bank'   => '<path d="m3 10 9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18" />',
  'check'  => '<path d="m5 12.5 4.5 4.5L19 7.5" />',
  'up'     => '<path d="M5 17 11 11l3 3 5-6M14 8h5v5" />',
  'wallet' => '<rect x="3" y="6" width="18" height="13" rx="2" /><path d="M16 12.5h2M3 10h18" />',
  'shield' => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.3 7.5 9.5 4.3-1.2 7.5-4.9 7.5-9.5V6z" /><path d="m8.8 12.2 2.3 2.3 4.2-4.6" />',
  'coin'   => '<circle cx="12" cy="12" r="8.5" /><path d="M12 7.5v9M14.5 9.5h-3.7a1.6 1.6 0 0 0 0 3.2h2.4a1.6 1.6 0 0 1 0 3.2H9.3" />',
);

$offer_scene_icon = static function ( $name ) use ( $offer_scene_icons ) {
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $offer_scene_icons[ $name ] . '</svg>';
};

// Znaki marki: sygnet „Di” i pełne logo.
$offer_scene_sign = '<img class="os-sign" src="' . esc_url( doginvoice_asset_url( '/src/assets/images/favicon.svg' ) ) . '" alt="" width="32" height="32" loading="lazy" />';
$offer_scene_logo = '<img class="os-logo" src="' . esc_url( doginvoice_asset_url( '/src/assets/images/logo.svg' ) ) . '" alt="" width="186" height="31" loading="lazy" />';
?>
<div class="offer-scene offer-scene--<?php echo esc_attr( $offer_scene ); ?>" aria-hidden="true">
  <div class="offer-scene-stage">
    <i class="os-blob os-blob--a"></i>
    <i class="os-blob os-blob--b"></i>

    <?php // phpcs:disable WordPress.Security.EscapeOutput -- ikony to stały kod SVG z tablicy wyżej. ?>
    <?php if ( 'ksef' === $offer_scene ) : ?>

      <i class="os-ghost os-ghost--ksef"></i>

      <div class="os-card os-ksef">
        <div class="os-card-head">
          <span class="os-card-title">Koszty</span>
          <span class="os-pill os-pill--sync"><i class="os-spinner"></i>KSeF</span>
        </div>
        <?php
        // Krok pojawienia się wiersza (0 = jest od początku), szerokość kreski, kwota.
        $offer_scene_rows = array(
          array( 0, 38, '984,00 zł' ),
          array( 2, 62, '7 025,88 zł' ),
          array( 4, 44, '1 230,00 zł' ),
          array( 6, 54, '306,27 zł' ),
        );
        foreach ( $offer_scene_rows as $offer_scene_row ) :
          ?>
          <div class="os-row"<?php echo $offer_scene_row[0] ? ' data-in="' . esc_attr( $offer_scene_row[0] ) . '"' : ''; ?>>
            <span class="os-tile os-tile--green"><?php echo $offer_scene_icon( 'doc' ); ?></span>
            <span class="os-row-lines"><i class="os-line" style="width: <?php echo esc_attr( $offer_scene_row[1] ); ?>%"></i></span>
            <b class="os-amount"><?php echo esc_html( $offer_scene_row[2] ); ?></b>
            <b class="os-badge os-badge--ksef">KSeF</b>
          </div>
        <?php endforeach; ?>
      </div>

      <?php // Powiadomienie e-mail o nowych fakturach, na wierzchu listy. ?>
      <div class="os-mail" data-in="8">
        <?php echo $offer_scene_sign; ?>
        <span class="os-mail-body">
          <span class="os-mail-subject">3 nowe faktury z KSeF</span>
          <span class="os-mail-meta">Doginvoice · teraz</span>
        </span>
      </div>

    <?php elseif ( 'issue' === $offer_scene ) : ?>

      <i class="os-ghost os-ghost--sheet"></i>

      <div class="os-card os-issue">
        <div class="os-card-head">
          <span class="os-card-title">Nowa faktura</span>
          <?php // Status wysyłki: „Wysyłanie” pojawia się w kroku 5 i w kroku 7 ustępuje „Wysłana”. ?>
          <span class="os-swap">
            <span data-in="5"><span class="os-pill os-pill--sync" data-out="7"><i class="os-spinner"></i>Wysyłanie</span></span>
            <span class="os-pill os-pill--done" data-in="7"><?php echo $offer_scene_icon( 'check' ); ?>Wysłana</span>
          </span>
        </div>
        <?php
        $offer_scene_fields = array(
          array( 1, 'Nabywca', 'Studio Maro' ),
          array( 2, 'Kwota', '4 920,00 zł' ),
          array( 3, 'Termin', '14.12.2026' ),
        );
        foreach ( $offer_scene_fields as $offer_scene_field ) :
          ?>
          <div class="os-field">
            <span class="os-field-label"><?php echo esc_html( $offer_scene_field[1] ); ?></span>
            <span class="os-field-value">
              <i class="os-line" data-out="<?php echo esc_attr( $offer_scene_field[0] ); ?>"></i>
              <b data-in="<?php echo esc_attr( $offer_scene_field[0] ); ?>"><?php echo esc_html( $offer_scene_field[2] ); ?></b>
            </span>
          </div>
        <?php endforeach; ?>
      </div>

      <?php // Gotowa faktura: kartka pojawia się, gdy pola są wypełnione. ?>
      <div class="os-sheet">
        <div class="os-doc" data-in="4">
          <i class="os-line os-line--dark" style="width: 46%"></i>
          <i class="os-line" style="width: 70%"></i>
          <i class="os-line" style="width: 52%"></i>
          <span class="os-doc-gap"></span>
          <i class="os-line" style="width: 100%"></i>
          <i class="os-line" style="width: 100%"></i>
          <i class="os-line" style="width: 78%"></i>
        </div>
      </div>

      <?php // Potwierdzenie z KSeF, na wierzchu kartki. ?>
      <div class="os-mail os-mail--issue" data-in="8">
        <?php echo $offer_scene_sign; ?>
        <span class="os-mail-body">
          <span class="os-mail-subject">Przyjęta w KSeF</span>
          <span class="os-mail-meta">Numer KSeF nadany</span>
        </span>
      </div>

    <?php elseif ( 'ocr' === $offer_scene ) : ?>

      <i class="os-ghost os-ghost--doc"></i>

      <div class="os-doc">
        <i class="os-line os-line--dark" style="width: 46%"></i>
        <i class="os-line" style="width: 70%"></i>
        <i class="os-line" style="width: 52%"></i>
        <span class="os-doc-gap"></span>
        <i class="os-line" style="width: 100%"></i>
        <i class="os-line" style="width: 100%"></i>
        <i class="os-line" style="width: 78%"></i>
        <span class="os-doc-total"><i class="os-line" style="width: 34%"></i><i class="os-line os-line--dark" style="width: 30%"></i></span>
        <i class="os-scan"></i>
      </div>

      <div class="os-card os-ocr">
        <div class="os-card-head">
          <?php echo $offer_scene_logo; ?>
          <span class="os-pill os-pill--ai">AI</span>
          <span class="os-pill os-pill--done" data-in="8"><?php echo $offer_scene_icon( 'check' ); ?>3 s</span>
        </div>
        <?php
        $offer_scene_fields = array(
          array( 3, 'Dostawca', 'Hurtownia Elektro' ),
          array( 4, 'Kwota', '7 025,88 zł' ),
          array( 5, 'Termin', '08.12.2026' ),
        );
        foreach ( $offer_scene_fields as $offer_scene_field ) :
          ?>
          <div class="os-field">
            <span class="os-field-label"><?php echo esc_html( $offer_scene_field[1] ); ?></span>
            <span class="os-field-value">
              <i class="os-line" data-out="<?php echo esc_attr( $offer_scene_field[0] ); ?>"></i>
              <b data-in="<?php echo esc_attr( $offer_scene_field[0] ); ?>"><?php echo esc_html( $offer_scene_field[2] ); ?></b>
            </span>
          </div>
        <?php endforeach; ?>
      </div>

    <?php elseif ( 'transfer' === $offer_scene ) : ?>

      <?php
      // Przykładowy numer KSeF w formacie NIP-RRRRMMDD-12 znaków-2 znaki kontrolne.
      // Łamany na dwie linie, żeby zmieścił się w kartach.
      $offer_scene_ksef = array( '5261040828-20270112-', '8A0D3F1B2C44-7E' );
      ?>

      <i class="os-ghost os-ghost--transfer"></i>

      <?php // Faktura pobrana z KSeF: numer KSeF jest podświetlony od początku. ?>
      <div class="os-card os-kinvoice">
        <div class="os-card-head">
          <span class="os-tile os-tile--green"><?php echo $offer_scene_icon( 'doc' ); ?></span>
          <span class="os-row-lines"><i class="os-line os-line--dark" style="width: 78%"></i><i class="os-line" style="width: 52%"></i></span>
          <b class="os-badge os-badge--ksef">KSeF</b>
        </div>
        <div class="os-field">
          <span class="os-field-label">Kwota</span>
          <span class="os-field-value"><b>4 920,00 zł</b></span>
        </div>
        <div class="os-knum">
          <span class="os-field-label">Numer KSeF</span>
          <span class="os-knum-value"><?php echo esc_html( $offer_scene_ksef[0] ); ?><br /><?php echo esc_html( $offer_scene_ksef[1] ); ?></span>
        </div>
      </div>

      <?php // Sygnet między fakturą a przelewem: Doginvoice przepisuje dane. ?>
      <span class="os-link os-link--transfer" data-in="1"><?php echo $offer_scene_sign; ?></span>

      <div class="os-card os-xfer">
        <div class="os-card-head">
          <span class="os-tile os-tile--blue"><?php echo $offer_scene_icon( 'bank' ); ?></span>
          <span class="os-card-title">Przelew</span>
          <span class="os-swap">
            <span data-in="2"><span class="os-pill os-pill--sync" data-out="7"><i class="os-spinner"></i>Uzupełnianie</span></span>
            <span class="os-pill os-pill--done" data-in="7"><?php echo $offer_scene_icon( 'check' ); ?>Gotowy</span>
          </span>
        </div>
        <?php
        $offer_scene_fields = array(
          array( 3, 'Odbiorca', 'Hurtownia Elektro' ),
          array( 4, 'Kwota', '4 920,00 zł' ),
        );
        foreach ( $offer_scene_fields as $offer_scene_field ) :
          ?>
          <div class="os-field">
            <span class="os-field-label"><?php echo esc_html( $offer_scene_field[1] ); ?></span>
            <span class="os-field-value">
              <i class="os-line" data-out="<?php echo esc_attr( $offer_scene_field[0] ); ?>"></i>
              <b data-in="<?php echo esc_attr( $offer_scene_field[0] ); ?>"><?php echo esc_html( $offer_scene_field[2] ); ?></b>
            </span>
          </div>
        <?php endforeach; ?>
        <?php // Tytuł przelewu: najważniejszy moment sceny, numer KSeF wpada w krok 5. ?>
        <div class="os-knum os-knum--title">
          <span class="os-field-label">Tytuł przelewu</span>
          <span class="os-knum-slot">
            <span class="os-knum-empty" data-out="5"><i class="os-line" style="width: 100%"></i><i class="os-line" style="width: 46%"></i></span>
            <span class="os-knum-value" data-in="5"><?php echo esc_html( $offer_scene_ksef[0] ); ?><br /><?php echo esc_html( $offer_scene_ksef[1] ); ?></span>
          </span>
        </div>
      </div>

      <?php // Weryfikacja rachunku odbiorcy, pod fakturą. ?>
      <div class="os-mail os-mail--transfer" data-in="8">
        <span class="os-tile os-tile--solid"><?php echo $offer_scene_icon( 'shield' ); ?></span>
        <span class="os-mail-body">
          <span class="os-mail-subject">Rachunek na białej liście</span>
          <span class="os-mail-meta">Sprawdzone w wykazie VAT</span>
        </span>
      </div>

    <?php elseif ( 'payments' === $offer_scene ) : ?>

      <i class="os-ghost os-ghost--invoices"></i>

      <div class="os-card os-bank">
        <div class="os-card-head">
          <span class="os-tile os-tile--blue"><?php echo $offer_scene_icon( 'bank' ); ?></span>
          <span class="os-card-title">Bank</span>
        </div>
        <div class="os-transfer" data-in="1">
          <i class="os-line" style="width: 62%"></i><b>+4 920 zł</b>
        </div>
        <div class="os-transfer" data-in="3">
          <i class="os-line" style="width: 46%"></i><b>+1 230 zł</b>
        </div>
      </div>

      <?php // Sygnet między bankiem a fakturami: to Doginvoice dopasowuje wpłaty. ?>
      <span class="os-link"><?php echo $offer_scene_sign; ?></span>

      <div class="os-card os-invoices">
        <?php
        // Inicjał i kolor kółka, szerokość kresek, statusy: przed, po, krok zmiany.
        $offer_scene_invoices = array(
          array( 'M', 'green', 72, 'unpaid', 'Nieopłacona', 'paid', 'Opłacona', 2 ),
          array( 'S', 'blue', 54, 'unpaid', 'Nieopłacona', 'paid', 'Opłacona', 4 ),
          array( 'A', 'amber', 64, 'overdue', 'Po terminie', 'reminder', 'Przypomnienie', 7 ),
        );
        foreach ( $offer_scene_invoices as $offer_scene_invoice ) :
          ?>
          <div class="os-invoice">
            <span class="os-avatar os-avatar--<?php echo esc_attr( $offer_scene_invoice[1] ); ?>"><?php echo esc_html( $offer_scene_invoice[0] ); ?></span>
            <span class="os-row-lines">
              <i class="os-line os-line--dark" style="width: <?php echo esc_attr( $offer_scene_invoice[2] ); ?>%"></i>
              <i class="os-line" style="width: <?php echo esc_attr( $offer_scene_invoice[2] - 26 ); ?>%"></i>
            </span>
            <span class="os-swap">
              <b class="os-badge os-badge--<?php echo esc_attr( $offer_scene_invoice[3] ); ?>" data-out="<?php echo esc_attr( $offer_scene_invoice[7] ); ?>"><?php echo esc_html( $offer_scene_invoice[4] ); ?></b>
              <b class="os-badge os-badge--<?php echo esc_attr( $offer_scene_invoice[5] ); ?>" data-in="<?php echo esc_attr( $offer_scene_invoice[7] ); ?>">
                <?php echo 'reminder' === $offer_scene_invoice[5] ? $offer_scene_icon( 'mail' ) : ''; ?><?php echo esc_html( $offer_scene_invoice[6] ); ?>
              </b>
            </span>
          </div>
        <?php endforeach; ?>
      </div>

    <?php elseif ( 'analytics' === $offer_scene ) : ?>

      <div class="os-stats">
        <div class="os-card os-stat" data-in="1">
          <span class="os-tile os-tile--blue"><?php echo $offer_scene_icon( 'up' ); ?></span>
          <span class="os-stat-body"><small>Przychody</small><b>128 400 zł</b></span>
        </div>
        <div class="os-card os-stat" data-in="2">
          <span class="os-tile os-tile--amber"><?php echo $offer_scene_icon( 'wallet' ); ?></span>
          <span class="os-stat-body"><small>Koszty</small><b>84 150 zł</b></span>
        </div>
        <div class="os-card os-stat" data-in="3">
          <span class="os-tile os-tile--green"><?php echo $offer_scene_icon( 'coin' ); ?></span>
          <span class="os-stat-body"><small>Zysk</small><b>44 250 zł</b></span>
          <em class="os-stat-change">+12%</em>
        </div>
      </div>

      <div class="os-card os-chart">
        <div class="os-chart-head">
          <span class="os-live-label"><i class="os-live"></i>Na żywo</span>
          <?php echo $offer_scene_logo; ?>
        </div>
        <div class="os-bars">
          <?php
          // Wysokości słupków w procentach: przychody, koszty.
          $offer_scene_bars = array(
            array( 42, 30 ),
            array( 50, 38 ),
            array( 46, 41 ),
            array( 62, 40 ),
            array( 58, 47 ),
            array( 74, 49 ),
            array( 81, 55 ),
            array( 96, 62 ),
          );
          foreach ( $offer_scene_bars as $offer_scene_index => $offer_scene_bar ) :
            $offer_scene_step = min( 8, 3 + (int) floor( $offer_scene_index / 2 ) + ( $offer_scene_index % 2 ) );
            ?>
            <span class="os-bar-group">
              <i class="os-bar os-bar--in" data-grow="<?php echo esc_attr( $offer_scene_step ); ?>" style="height: <?php echo esc_attr( $offer_scene_bar[0] ); ?>%"></i>
              <i class="os-bar os-bar--out" data-grow="<?php echo esc_attr( $offer_scene_step ); ?>" style="height: <?php echo esc_attr( $offer_scene_bar[1] ); ?>%"></i>
            </span>
          <?php endforeach; ?>
        </div>
      </div>

    <?php endif; ?>
    <?php // phpcs:enable WordPress.Security.EscapeOutput ?>
  </div>
</div>
