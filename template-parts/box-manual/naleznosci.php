<?php

/**
 * Instrukcja Doginvoice Box: Należności i płatności
 *
 * @package doginvoice
 */
?>
<h3>Kto ma zapłacić Tobie, a komu Ty</h3>
<p>Przesuń pulpit w lewo. <strong>Należności</strong> to pieniądze, na które czekasz. <strong>Do zapłaty</strong> to Twoje nieopłacone faktury. Na każdej karcie są trzy najpilniejsze.</p>
<ul class="box-manual-list box-manual-list--dots">
  <li><span class="box-manual-dot box-manual-dot--red" aria-hidden="true"></span><strong>Czerwony:</strong> po terminie.</li>
  <li><span class="box-manual-dot box-manual-dot--orange" aria-hidden="true"></span><strong>Pomarańczowy:</strong> termin dziś lub jutro.</li>
  <li><span class="box-manual-dot box-manual-dot--grey" aria-hidden="true"></span><strong>Szary:</strong> jest jeszcze czas.</li>
</ul>
<p>Dotknij faktury, żeby zobaczyć szczegóły, albo tytułu karty, żeby otworzyć listę.</p>
<div class="box-manual-pair">
  <?php doginvoice_box_manual_screen('ekran-naleznosci', 'Ekran z kartami Należności i Do zapłaty'); ?>
  <?php doginvoice_box_manual_screen('ekran-lista-faktur', 'Lista faktur do zapłaty z kwotami i terminami'); ?>
</div>
<p>Lista mieści najpilniejsze faktury. Wszystkie znajdziesz w aplikacji.</p>
