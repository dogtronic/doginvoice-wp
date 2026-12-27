<?php

/**
 * Instrukcja Doginvoice Box: Kolory diody
 *
 * @package doginvoice
 */
?>
<h3>Jeden rzut oka wystarczy</h3>
<div class="box-manual-card">
  <?php doginvoice_box_manual_image('dioda.svg', 'Trzy Boxy z diodą w kolorze zielonym, pomarańczowym i czerwonym'); ?>
  <table class="box-manual-table">
    <thead>
      <tr>
        <th scope="col">Kolor</th>
        <th scope="col">Co oznacza</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row"><span class="box-manual-dot box-manual-dot--green" aria-hidden="true"></span>Zielony</th>
        <td>Wszystko w terminie.</td>
      </tr>
      <tr>
        <th scope="row"><span class="box-manual-dot box-manual-dot--orange" aria-hidden="true"></span>Pomarańczowy</th>
        <td>Masz coś do zapłaty dziś lub jutro.</td>
      </tr>
      <tr>
        <th scope="row"><span class="box-manual-dot box-manual-dot--red" aria-hidden="true"></span>Czerwony</th>
        <td>Coś jest po terminie: Twoja płatność albo należność od klienta.</td>
      </tr>
      <tr>
        <th scope="row"><span class="box-manual-dot box-manual-dot--blue" aria-hidden="true"></span>Niebieski błysk co kilka sekund</th>
        <td>Masz nieprzeczytane powiadomienia.</td>
      </tr>
      <tr>
        <th scope="row"><span class="box-manual-dot box-manual-dot--off" aria-hidden="true"></span>Nie świeci</th>
        <td>Trwa cisza nocna lub „Nie przeszkadzać” albo dioda jest wyłączona w ustawieniach.</td>
      </tr>
    </tbody>
  </table>
</div>
