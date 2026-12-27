<?php

/**
 * Instrukcja Doginvoice Box: Opłacanie faktur
 *
 * @package doginvoice
 */
?>
<h3>Zapłać kodem QR</h3>
<ol class="box-manual-list">
  <li>Otwórz fakturę z karty <strong>Do zapłaty</strong> i dotknij <strong>Zapłać kodem QR</strong>.</li>
  <li>W aplikacji banku wybierz skanowanie kodu QR i zeskanuj ekran Boxa. Dane przelewu wypełnią się same.</li>
  <li>Sprawdź dane i zatwierdź przelew w banku.</li>
  <li>Na Boxie dotknij <strong>Oznacz jako opłaconą</strong>, a potem dotknij jeszcze raz, żeby potwierdzić.</li>
</ol>
<div class="box-manual-pair">
  <?php doginvoice_box_manual_screen('ekran-faktura', 'Szczegóły faktury z przyciskami Oznacz jako opłaconą i Zapłać kodem QR'); ?>
  <?php doginvoice_box_manual_screen('ekran-kod-qr-przelewu', 'Przykładowy ekran z kodem QR przelewu, kwotą, odbiorcą i rachunkiem'); ?>
</div>
<p class="box-manual-note">Box sam nie wykonuje przelewów i nie wie, czy przelew wyszedł. Płatność zawsze zatwierdzasz w swoim banku.</p>
<p>Kod QR działa dla kwot do <strong>9&nbsp;999,99&nbsp;zł</strong> i tylko wtedy, gdy na fakturze jest numer rachunku.</p>

<div class="box-manual-row">
  <div>
    <h3>Oznacz fakturę jako opłaconą</h3>
    <p>Dotknij <strong>Oznacz jako opłaconą</strong> w szczegółach faktury. Przez 5 sekund możesz to cofnąć przyciskiem <strong>Cofnij</strong>. Potem zmiana trafia do Doginvoice. Działa to także dla faktur, za które zapłacił Ci klient.</p>
  </div>
  <?php doginvoice_box_manual_screen('ekran-faktura-cofnij', 'Szczegóły faktury po oznaczeniu jako opłacona, z przyciskiem Cofnij'); ?>
</div>
