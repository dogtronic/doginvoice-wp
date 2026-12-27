<?php

/**
 * Instrukcja Doginvoice Box: Noc, poranek i wygaszacz
 *
 * @package doginvoice
 */
?>
<h3>Cisza nocna</h3>
<p>Od 22:00 do 7:00 Box nie gra, dioda nie świeci, a ekran jest przyciemniony. Powiadomienia nadal trafiają na listę.</p>

<h3>Rano</h3>
<p>Po pierwszym dotknięciu Box pokaże, <strong>co przyszło w nocy</strong>. Raz dziennie przypomni też o <strong>pilnych płatnościach</strong>: z terminem dziś, jutro albo po terminie.</p>
<div class="box-manual-pair">
  <?php doginvoice_box_manual_screen('ekran-podsumowanie-nocy', 'Ekran W nocy przyszło z liczbą wpłat i faktur'); ?>
  <?php doginvoice_box_manual_screen('ekran-pilne-platnosci', 'Ekran Pilne płatności z trzema fakturami'); ?>
</div>

<div class="box-manual-row">
  <div>
    <h3>Wygaszacz</h3>
    <p>Po 5 minutach bez dotyku Box pokazuje zegar, wynik miesiąca lub najbliższy termin i liczbę nowych powiadomień. Dotknij ekranu, żeby wrócić.</p>
  </div>
  <?php doginvoice_box_manual_screen('ekran-wygaszacz', 'Wygaszacz: duży zegar, wynik miesiąca i liczba powiadomień'); ?>
</div>
