<?php

/**
 * Instrukcja Doginvoice Box: Aktualizacje i reset
 *
 * @package doginvoice
 */
?>
<div class="box-manual-row">
  <div>
    <h3>Zainstaluj aktualizację</h3>
    <ol class="box-manual-list">
      <li>Wejdź w <strong>Ustawienia › Urządzenie</strong>.</li>
      <li>Jeśli przy <strong>Oprogramowanie</strong> widzisz pomarańczowy napis „dostępna…”, dotknij go.</li>
      <li>Poczekaj, aż Box pobierze nową wersję i uruchomi się ponownie.</li>
    </ol>
    <p class="box-manual-note">Nie odłączaj zasilania podczas aktualizacji. Jeśli się nie uda, Box dalej działa na poprzedniej wersji.</p>
  </div>
  <?php doginvoice_box_manual_screen('ekran-aktualizacja', 'Ustawienia urządzenia z informacją o dostępnej aktualizacji'); ?>
</div>

<div class="box-manual-row">
  <div>
    <h3>Przywróć ustawienia fabryczne</h3>
    <p>Zrób to, zanim oddasz Box innej osobie. Wejdź w <strong>Ustawienia › Urządzenie › Przywróć ustawienia fabryczne</strong> i dotknij <strong>Resetuj</strong>. Box zapomni sieć Wi-Fi, konto i ustawienia. Dane w Doginvoice zostają bez zmian. Urządzenie usuń też z listy w aplikacji.</p>
  </div>
  <?php doginvoice_box_manual_screen('ekran-reset', 'Pytanie Przywrócić ustawienia fabryczne z przyciskami Anuluj i Resetuj'); ?>
</div>
