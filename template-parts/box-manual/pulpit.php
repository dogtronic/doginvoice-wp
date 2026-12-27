<?php

/**
 * Instrukcja Doginvoice Box: Pulpit
 *
 * @package doginvoice
 */
?>
<h3>Wynik firmy na jednym ekranie</h3>
<div class="box-manual-card box-manual-row box-manual-row--media-first">
  <?php doginvoice_box_manual_image('pulpit-opis', 'Pulpit z numerami: logo, zębatka, dzwonek, karta miesiąca, karta roku'); ?>
  <ol class="box-manual-legend">
    <li><strong>Logo.</strong> Na pulpicie odświeża dane, na innych ekranach wraca do pulpitu.</li>
    <li><strong>Zębatka.</strong> Otwiera ustawienia.</li>
    <li><strong>Dzwonek i zegar.</strong> Otwierają listę powiadomień. Liczba oznacza nieprzeczytane.</li>
    <li><strong>Bieżący miesiąc.</strong> Wynik, zmiana względem poprzedniego miesiąca, przychody i koszty. Pasek pokazuje, jaką część przychodów zjadają koszty, a jaka zostaje jako marża.</li>
    <li><strong>Cały rok.</strong> Wynik, przychody, koszty i wykres. Dotknij karty, żeby zobaczyć poszczególne miesiące.</li>
  </ol>
</div>
<div class="box-manual-row">
  <p>Kwoty na pulpicie są <strong>netto</strong>. Zysk jest zielony, strata czerwona.</p>
  <?php doginvoice_box_manual_screen('ekran-rok', 'Ekran Rok 2026 z wykresem wyniku dla każdego miesiąca', 'Dotknij słupka, żeby zobaczyć wynik wybranego miesiąca.'); ?>
</div>

<div class="box-manual-row">
  <div>
    <h3>Dodatkowe ikony u góry</h3>
    <ul class="box-manual-list">
      <li><strong>Przekreślone Wi-Fi:</strong> Box nie ma połączenia. Obok nazwy miesiąca widać wtedy, z której godziny są dane. Dotknij ikony, żeby zmienić sieć.</li>
      <li><strong>Księżyc:</strong> dźwięki są wyciszone, bo trwa cisza nocna albo tryb „Nie przeszkadzać”.</li>
    </ul>
  </div>
  <?php doginvoice_box_manual_screen('ekran-pulpit-bez-wifi', 'Pulpit bez połączenia: przekreślona ikona Wi-Fi i napis dane z 09:12'); ?>
</div>
