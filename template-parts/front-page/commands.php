<?php
/**
 * Front page section: „Wytresowaliśmy program do faktur” (Borys i komendy)
 *
 * Interaktywna wersja reklamy „Dobry pies”: odwiedzający wydaje komendę,
 * Borys ją wykonuje. Scenki rysuje src/js/commands.js na canvasie, a treść
 * (komendy i opisy) jest w HTML, więc działa też bez JavaScriptu.
 *
 * @package doginvoice
 */

$commands = array(
  'aport'  => array(
    'name' => 'Aport',
    'text' => 'Przynosi faktury z KSeF, z maila i ze zdjęć.',
    'done' => 'Nowe faktury z KSeF pobierają się same.',
  ),
  'szukaj' => array(
    'name' => 'Szukaj',
    'text' => 'Wywęszy w banku, kto jeszcze nie zapłacił.',
    'done' => 'Wpłaty z banku same trafiają do faktur.',
  ),
  'glos'   => array(
    'name' => 'Daj głos',
    'text' => 'Kulturalnie przypomni klientowi o płatności.',
    'done' => 'Przypomina 3, 7, 14 i 30 dni po terminie.',
  ),
);
?>
<!-- ===== BORYS I KOMENDY ===== -->
<section
  id="komendy"
  class="commands max-width"
  aria-labelledby="commands-title"
  data-commands
  data-art="<?php echo esc_url( doginvoice_asset_url( '/src/js/borys-art.js' ) ); ?>">
  <header class="commands-head">
    <div class="badge badge--light" data-aos="fade-up">
      <span class="badge-text">Poznaj Borysa</span>
    </div>
    <h2 id="commands-title" class="commands-title typography--h2" data-aos="fade-up">
      Wytresowaliśmy program do faktur
    </h2>
    <p class="commands-lead typography--body-lg" data-remove-orphans data-aos="fade-up">
      Wydaj Borysowi komendę i zobacz, co zrobi Doginvoice.
    </p>
  </header>

  <div class="commands-card" data-aos="fade-up">
    <div class="commands-media">
      <div class="commands-scene">
        <img
          class="commands-scene-fallback"
          src="<?php echo esc_url( get_template_directory_uri() . '/src/assets/images/borys/borys-siedzi.svg' ); ?>"
          alt=""
          width="1080"
          height="1080"
          loading="lazy" />
        <canvas class="commands-canvas" width="1000" height="860" aria-hidden="true"></canvas>
        <p class="commands-caption" aria-live="polite" data-commands-caption>Czeka na komendę.</p>
      </div>
    </div>

    <div class="commands-panel">
      <ul class="commands-list">
        <?php foreach ( $commands as $command_key => $command ) : ?>
          <li>
            <button
              class="commands-button"
              type="button"
              data-command="<?php echo esc_attr( $command_key ); ?>"
              data-caption="<?php echo esc_attr( $command['done'] ); ?>"
              aria-pressed="false">
              <span class="commands-button-name typography--h4"><?php echo esc_html( $command['name'] ); ?></span>
              <span class="commands-button-text typography--body-md" data-remove-orphans><?php echo esc_html( $command['text'] ); ?></span>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>
      <a
        class="commands-cta btn"
        size="bg"
        color="green"
        href="https://app.doginvoice.com/register"
        target="_blank">
        <span class="btn-title">Załóż darmowe konto</span>
      </a>
    </div>
  </div>
</section>
