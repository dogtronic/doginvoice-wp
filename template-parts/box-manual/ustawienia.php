<?php

/**
 * Instrukcja Doginvoice Box: Ustawienia
 *
 * @package doginvoice
 */
?>
<div class="box-manual-row">
  <div>
    <h3>Dopasuj Box do siebie</h3>
    <p>Dotknij zębatki. Zmiany zapisują się od razu.</p>
  </div>
  <?php doginvoice_box_manual_screen('ekran-ustawienia', 'Menu ustawień: Powiadomienia, Ekran, Urządzenie'); ?>
</div>

<div class="box-manual-row">
  <div>
    <h3>Powiadomienia</h3>
    <ul class="box-manual-list">
      <li><strong>Rodzaje powiadomień.</strong> Każdy wyłączysz osobno. Dane na pulpicie nadal będą się aktualizować.</li>
      <li><strong>Głośność.</strong> Wyłączona albo jeden z trzech poziomów.</li>
      <li><strong>Cisza nocna.</strong> Włącz lub wyłącz. Godziny 22:00–7:00 są stałe.</li>
      <li><strong>Dioda stanu.</strong> Włącz lub wyłącz światło diody.</li>
    </ul>
  </div>
  <?php doginvoice_box_manual_screen('ekran-ustawienia-powiadomienia', 'Ustawienia powiadomień, głośności, ciszy nocnej i diody'); ?>
</div>

<div class="box-manual-row">
  <div>
    <h3>Ekran</h3>
    <ul class="box-manual-list">
      <li><strong>Jasność.</strong> Od 20 do 100%.</li>
      <li><strong>Motyw.</strong> Jasny, ciemny albo automatyczny (ciemny od 19:00 do 7:00).</li>
      <li><strong>Wygaszacz.</strong> Wyłączony, po 5 lub po 15 minutach.</li>
      <li><strong>Ekran startowy.</strong> Pulpit albo Należności.</li>
    </ul>
  </div>
  <?php doginvoice_box_manual_screen('ekran-ustawienia-ekran', 'Ustawienia jasności, motywu, wygaszacza i ekranu startowego'); ?>
</div>

<div class="box-manual-row">
  <div>
    <h3>Urządzenie</h3>
    <ul class="box-manual-list">
      <li><strong>Wi-Fi.</strong> Zmień sieć, na przykład po wymianie routera.</li>
      <li><strong>Konto Doginvoice.</strong> Połącz konto. Jeśli jest już połączone, dwa dotknięcia je odłączą.</li>
      <li><strong>Oprogramowanie.</strong> Sprawdź wersję i zainstaluj aktualizację.</li>
    </ul>
  </div>
  <?php doginvoice_box_manual_screen('ekran-ustawienia-urzadzenie', 'Ustawienia urządzenia: Wi-Fi, konto, oprogramowanie i przywracanie ustawień fabrycznych'); ?>
</div>
