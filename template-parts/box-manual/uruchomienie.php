<?php

/**
 * Instrukcja Doginvoice Box: Pierwsze uruchomienie
 *
 * @package doginvoice
 */
?>
<h3>Przygotuj</h3>
<ul class="standard-list">
  <li>telefon z aparatem,</li>
  <li>nazwę i hasło sieci Wi-Fi <strong>2,4 GHz</strong> (z siecią 5 GHz Box się nie połączy),</li>
  <li>konto Doginvoice w planie <strong>Professional</strong> lub <strong>Business</strong>,</li>
  <li>zasilanie USB 5 V, minimum 1 A, na przykład ładowarkę do telefonu.</li>
</ul>

<h3>Plan i darmowy miesiąc</h3>
<p class="box-manual-note">Box działa wyłącznie z kontem Doginvoice w planie <strong>Professional</strong> lub <strong>Business</strong>.</p>
<p>Gdy wysyłamy Twój Box, dostajesz od nas maila z kodem na <strong>1 miesiąc planu Professional za darmo</strong>. Jeśli nie masz jeszcze planu Professional lub Business, użyj kodu, zanim połączysz Box z kontem. Kod wpiszesz w aplikacji: <strong>Ustawienia › Plan › Mam kod promocyjny</strong>.</p>

<div class="box-manual-steps">
  <div class="box-manual-card box-manual-step">
    <h3 class="box-manual-step-title">
      <span class="visually-hidden">Krok 1. </span><span class="box-manual-step-number" aria-hidden="true">1</span>
      <span>Podłącz zasilanie</span>
    </h3>
    <div class="box-manual-row">
      <div>
        <p>Wepnij kabel USB-C z tyłu Boxa. Po kilku sekundach zobaczysz logo, a potem ekran powitalny. Dotknij <strong>Połącz z Wi-Fi</strong>.</p>
        <p class="box-manual-note">Jeśli zamiast powitania zobaczysz czarny ekran ze strzałką, dotykaj po kolei wskazanych rogów. Tak Box dopasowuje dotyk, robi to tylko raz.</p>
      </div>
      <?php doginvoice_box_manual_screen('ekran-powitanie', 'Ekran powitalny z przyciskami Połącz z Wi-Fi i Pomiń'); ?>
    </div>
  </div>

  <div class="box-manual-card box-manual-step">
    <h3 class="box-manual-step-title">
      <span class="visually-hidden">Krok 2. </span><span class="box-manual-step-number" aria-hidden="true">2</span>
      <span>Połącz z Wi-Fi</span>
    </h3>
    <ol class="box-manual-list">
      <li>Zeskanuj aparatem telefonu kod QR z ekranu Boxa. Telefon połączy się z siecią <strong>Doginvoice-Box-XXXX</strong>.</li>
      <li>W telefonie otworzy się strona konfiguracji. Jeśli się nie otworzy, wpisz w przeglądarce <strong>192.168.4.1</strong>.</li>
      <li>Wybierz swoją sieć, wpisz hasło i dotknij <strong>Połącz</strong>.</li>
    </ol>
    <p>Gdy na ekranie pojawi się <strong>Połączono z Wi-Fi</strong>, telefon może wrócić do zwykłej sieci. Hasło zostaje tylko w pamięci Boxa.</p>
    <div class="box-manual-pair box-manual-pair--phone">
      <?php doginvoice_box_manual_screen('ekran-wifi', 'Ekran Boxa z kodem QR i trzema krokami połączenia z Wi-Fi'); ?>
      <figure class="box-manual-phone">
        <?php doginvoice_box_manual_image('telefon-wifi', 'Strona w telefonie: wybór sieci, hasło i przycisk Połącz', array('sizes' => '260px')); ?>
      </figure>
    </div>
  </div>

  <div class="box-manual-card box-manual-step">
    <h3 class="box-manual-step-title">
      <span class="visually-hidden">Krok 3. </span><span class="box-manual-step-number" aria-hidden="true">3</span>
      <span>Połącz z kontem Doginvoice</span>
    </h3>
    <p>Box sam pokaże <strong>8-znakowy kod</strong>.</p>
    <ol class="box-manual-list">
      <?php // Adres bez „https:”: skrypt programu partnerskiego (header.php) podmienia linki zaczynające się od https://app.doginvoice.com na rejestrację z kodem partnera. ?>
      <li>Zaloguj się na <a href="//app.doginvoice.com/dashboard/account/device" target="_blank" rel="noopener"><strong>app.doginvoice.com</strong></a>. Kod QR obok otwiera właściwą stronę w telefonie.</li>
      <li>Wejdź w <strong>Ustawienia › Urządzenia › Dodaj urządzenie</strong>.</li>
      <li>Wpisz kod z ekranu i wybierz firmę.</li>
    </ol>
    <p>Po chwili zobaczysz <strong>Połączono z kontem</strong>. Box uruchomi się ponownie i pokaże dane Twojej firmy.</p>
    <p>Kod jest ważny kilka minut. Gdy wygaśnie, Box sam pokaże nowy.</p>
    <div class="box-manual-pair">
      <?php doginvoice_box_manual_screen('ekran-kod', 'Ekran z 8-znakowym kodem do wpisania w aplikacji Doginvoice'); ?>
      <?php doginvoice_box_manual_screen('ekran-konto-polaczono', 'Ekran z zielonym znaczkiem i napisem Połączono z kontem'); ?>
    </div>
  </div>
</div>

<p class="box-manual-note">Możesz pominąć Wi-Fi albo konto i wrócić do nich później w <strong>Ustawienia › Urządzenie</strong>. Do tego czasu Box nie pokaże danych.</p>
