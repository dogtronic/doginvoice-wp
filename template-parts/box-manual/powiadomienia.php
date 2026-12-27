<?php

/**
 * Instrukcja Doginvoice Box: Powiadomienia
 *
 * @package doginvoice
 */
?>
<h3>Coś się dzieje? Box da znać</h3>
<p>Nowe powiadomienie zajmuje na kilka sekund cały ekran, gra dźwięk i mruga dioda. Dotknij go, żeby otworzyć szczegóły. Wpłatę od klienta poznasz po dźwięku kasy.</p>
<div class="box-manual-pair">
  <?php doginvoice_box_manual_screen('ekran-powiadomienie-wplata', 'Powiadomienie o wpłacie 4 920 zł od klienta'); ?>
  <?php doginvoice_box_manual_screen('ekran-powiadomienie-faktura', 'Powiadomienie o nowej fakturze kosztowej z KSeF'); ?>
</div>
<p>Box informuje o:</p>
<ul class="box-manual-list">
  <li>nowych fakturach kosztowych i sprzedażowych,</li>
  <li>wpłatach od klientów,</li>
  <li>zbliżających się terminach Twoich płatności,</li>
  <li>przypomnieniach wysłanych klientom, którzy nie zapłacili w terminie.</li>
</ul>

<div class="box-manual-row">
  <div>
    <h3>Lista powiadomień</h3>
    <p>Dotknij dzwonka. Box pamięta 30 ostatnich powiadomień, a nieprzeczytane mają zieloną kropkę.</p>
    <ul class="box-manual-list">
      <li><strong>Otwórz szczegóły:</strong> dotknij powiadomienia.</li>
      <li><strong>Zmień na przeczytane lub nieprzeczytane:</strong> przytrzymaj je przez chwilę.</li>
      <li><strong>Oznacz wszystkie:</strong> dotknij napisu w prawym górnym rogu.</li>
    </ul>
  </div>
  <?php doginvoice_box_manual_screen('ekran-lista-powiadomien', 'Lista powiadomień z przyciskami Poprzednia i Następna'); ?>
</div>
