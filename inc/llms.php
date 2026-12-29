<?php
/**
 * Plik llms.txt: krótki opis Doginvoice dla czatów AI (ChatGPT, Claude,
 * Perplexity). Zastępuje wersję generowaną przez Yoast, która zawiera tylko
 * listę kilku linków.
 *
 * Tekst jest napisany ręcznie w doginvoice_llms_txt(). Z WordPressa dochodzą
 * tylko plany z cennika strony głównej i lista wpisów bloga, żeby ceny
 * i linki nie rozjechały się ze stroną.
 *
 * Plik leży w katalogu głównym WordPressa (tam, gdzie zapisuje go Yoast).
 * Motyw nadpisuje go, gdy zmieni się jego treść: po wdrożeniu motywu, po
 * zapisaniu wpisu albo strony głównej. Yoast nie rusza pliku, którego sam
 * nie wygenerował, ale funkcję llms.txt w Yoast (Ustawienia → Funkcje
 * witryny) warto wyłączyć, żeby nie zgłaszał błędu generowania.
 *
 * @package doginvoice
 */

/**
 * Sekcja „Plany i ceny” z pól cennika strony głównej.
 *
 * @return string[] Wiersze Markdown.
 */
function doginvoice_llms_plans() {
	$front_id = (int) get_option( 'page_on_front' );
	$plans    = $front_id && function_exists( 'get_field' ) ? (array) get_field( 'pricing_plans', $front_id ) : array();
	$lines    = array();

	foreach ( $plans as $plan ) {
		$title = trim( (string) ( $plan['title'] ?? '' ) );
		if ( '' === $title ) {
			continue;
		}

		$monthly = $plan['price_monthly'] ?? '';
		$yearly  = $plan['price_yearly'] ?? '';

		if ( '' === $monthly || null === $monthly ) {
			$price = trim( (string) ( $plan['price_text'] ?? '' ) );
			$price = $price ? 'cena ustalana ' . mb_strtolower( $price ) : 'cena ustalana indywidualnie';
		} elseif ( 0.0 === (float) $monthly ) {
			$price = '0 zł, bezpłatny na zawsze';
		} else {
			$price = $monthly . ' zł netto miesięcznie';
			if ( '' !== $yearly && null !== $yearly && (float) $yearly < (float) $monthly ) {
				$price .= ' (' . $yearly . ' zł netto miesięcznie przy rozliczeniu rocznym)';
			}
		}

		$features = array();
		foreach ( (array) ( $plan['features'] ?? array() ) as $feature ) {
			$feature_title = trim( (string) ( $feature['title'] ?? '' ) );
			if ( '' !== $feature_title ) {
				$features[] = $feature_title;
			}
		}

		$lines[] = '- **' . $title . '**: ' . $price . ( $features ? '. ' . implode( ', ', $features ) . '.' : '.' );
	}

	return $lines;
}

/**
 * Treść pliku llms.txt.
 *
 * @return string
 */
function doginvoice_llms_txt() {
	$home    = home_url( '/' );
	$pricing = doginvoice_subpage_url( 'template-pricing.php' );
	$integr  = doginvoice_subpage_url( 'template-integrations.php' );
	$manual  = doginvoice_subpage_url( 'page-doginvoice-box-instrukcja.php' );

	$lines = array(
		'# Doginvoice',
		'',
		'> Doginvoice to polska aplikacja do kontroli finansów małych i średnich firm: sama pobiera faktury z KSeF, sprawdza w banku, które są opłacone, i przypomina klientom o zaległych płatnościach.',
		'',
		'Doginvoice działa w przeglądarce (app.doginvoice.com), bez instalacji. Nie jest programem księgowym: księgi dalej prowadzi księgowa, a Doginvoice pokazuje na bieżąco faktury, płatności i wynik firmy. Na jednym koncie można obsługiwać kilka firm. Od 1 grudnia 2026 w Doginvoice można też wystawiać faktury.',
		'',
		'Produkt tworzy Dogtronic, firma technologiczna z Lublina.',
		'',
		'## Funkcje',
		'',
		'- Pobieranie z KSeF: faktury kosztowe i przychodowe z Krajowego Systemu e-Faktur pobierają się automatycznie, XML zamienia się w czytelny PDF. Do połączenia wystarczy bezpłatny token z KSeF, bez certyfikatu kwalifikowanego.',
		'- Skanowanie faktur (OCR z AI): zdjęcie z telefonu, skan albo PDF, dane odczytane w kilka sekund.',
		'- Import z e-maila: dedykowany adres @doginvoice albo automatyczne czytanie skrzynki.',
		'- Wyciągi bankowe i dopasowanie wpłat: połączenie z bankiem albo wyciąg MT940 lub CSV; system dopasowuje wpłaty do faktur i pokazuje, co jest opłacone.',
		'- Przypomnienia o płatnościach (windykacja): automatyczne przypomnienia do klientów 3, 7, 14 i 30 dni po terminie.',
		'- Koszyk przelewów: paczka przelewów w jednym pliku do banku (ING, mBank, Nest Bank, banki spółdzielcze, split payment).',
		'- Kalendarz płatności: nieopłacone faktury na widoku miesiąca.',
		'- Projekty i rentowność: koszty i przychody przypisane do projektu.',
		'- Statystyki finansowe: marża, VAT, bilans, rankingi kontrahentów i kategorii.',
		'- Archiwum na Dysku Google: faktury w folderach według roku i miesiąca, do udostępnienia księgowej.',
		'- Publiczne API: klucze API i dokumentacja do łączenia własnych systemów.',
		'',
		'## Plany i ceny',
		'',
	);

	$plans = doginvoice_llms_plans();
	if ( $plans ) {
		$lines   = array_merge( $lines, $plans );
		$lines[] = '';
		$lines[] = 'Plan darmowy nie wymaga karty płatniczej. Plan można zmienić w każdej chwili, bez umowy i okresu wypowiedzenia.';
	} else {
		$lines[] = 'Aktualne plany i ceny: ' . ( $pricing ? $pricing : $home . '#price' );
	}

	$lines = array_merge(
		$lines,
		array(
			'',
			'## Integracje',
			'',
			'- KSeF (Krajowy System e-Faktur)',
			'- Programy do faktur: Fakturownia, inFakt, wFirma, iFirma',
			'- E-commerce: BaseLinker, Apilo',
			'- Poczta: Gmail i inne skrzynki e-mail',
			'- Banki: połączenie przez Kontomatik (odczyt historii transakcji, zgodnie z PSD2), wyciągi MT940 i CSV',
			'- Dysk Google (archiwum faktur)',
			'- Publiczne API',
			'',
			'## Strony',
			'',
			'- [Strona główna](' . $home . '): opis funkcji, opinie klientów i najczęstsze pytania',
		)
	);

	if ( $pricing ) {
		$lines[] = '- [Cennik](' . $pricing . '): plany, limity faktur i ceny';
	}
	if ( $integr ) {
		$lines[] = '- [Integracje](' . $integr . '): z czym łączy się Doginvoice';
	}

	$lines = array_merge(
		$lines,
		array(
			'- [Blog](' . doginvoice_blog_url() . '): poradniki o KSeF, fakturach i płatnościach',
			'- [Słowniczek KSeF](' . doginvoice_glossary_url() . '): definicje pojęć: numer KSeF, token, UPO, FA(3), tryb offline24 i inne',
			'- [Doginvoice Box](' . home_url( '/box/' ) . '): mały ekran na biurko pokazujący finanse firmy na żywo',
			$manual ? '- [Instrukcja Doginvoice Box](' . $manual . '): podłączenie, obsługa, kolory diody i rozwiązywanie problemów' : null,
			'- [Program partnerski](' . home_url( '/zostan-partnerem/' ) . '): prowizja za polecenie Doginvoice',
			'- [Ostatnie zmiany](' . home_url( '/changelog/' ) . '): nowe funkcje w aplikacji',
			'- [Kontakt](' . home_url( '/kontakt/' ) . ')',
			'',
			'## Aplikacja i narzędzia',
			'',
			'- [Aplikacja](https://app.doginvoice.com/): rejestracja i logowanie',
			'- [Demo bez rejestracji](https://app.doginvoice.com/demo): aplikacja na przykładowych danych',
			'- [Dokumentacja API](https://api.doginvoice.com/api/v1/docs)',
			'- [Generator PDF z faktury KSeF](https://ksef.doginvoice.com/generator-faktur-pdf-ksef.php): darmowe narzędzie, zamienia XML z KSeF na PDF',
		)
	);

	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 30,
		)
	);

	if ( $posts ) {
		$lines[] = '';
		$lines[] = '## Poradniki';
		$lines[] = '';
		foreach ( $posts as $post ) {
			$lines[] = '- [' . wp_strip_all_tags( get_the_title( $post ) ) . '](' . get_permalink( $post ) . ')';
		}
	}

	// null to pominięta linia (podstrona, której jeszcze nie ma).
	$lines = array_filter(
		$lines,
		static function ( $line ) {
			return null !== $line;
		}
	);

	return implode( "\n", $lines ) . "\n";
}

/**
 * Zapisuje llms.txt w katalogu głównym WordPressa, jeśli treść się zmieniła.
 */
function doginvoice_llms_sync() {
	$content = doginvoice_llms_txt();
	$file    = ABSPATH . 'llms.txt';

	// phpcs:disable WordPress.WP.AlternativeFunctions -- prosty plik tekstowy obok robots.txt.
	if ( file_exists( $file ) && file_get_contents( $file ) === $content ) {
		return;
	}

	if ( is_writable( file_exists( $file ) ? $file : ABSPATH ) ) {
		file_put_contents( $file, $content );
	}
	// phpcs:enable WordPress.WP.AlternativeFunctions
}

// Po zmianie wpisu, strony (cennik na stronie głównej) albo po usunięciu wpisu.
add_action( 'save_post_post', 'doginvoice_llms_sync', 20 );
add_action( 'save_post_page', 'doginvoice_llms_sync', 20 );
add_action( 'acf/save_post', 'doginvoice_llms_sync', 20 );
add_action( 'deleted_post', 'doginvoice_llms_sync', 20 );

/**
 * Po wdrożeniu nowej wersji motywu (zmieniony ten plik albo inc/subpages.php)
 * i po wejściu cennika 2027 (inc/pricing.php)
 * odświeża llms.txt przy pierwszym wejściu na stronę.
 */
function doginvoice_llms_sync_on_deploy() {
	// Podgląd cennika 2027 nie może zapisać nowych cen do pliku przed terminem.
	if ( doginvoice_pricing_is_preview() ) {
		return;
	}

	$version = filemtime( __FILE__ ) . '-' . filemtime( __DIR__ . '/subpages.php' ) . ( doginvoice_pricing_2027() ? '-2027' : '' );

	if ( get_option( 'doginvoice_llms_version' ) === $version ) {
		return;
	}

	update_option( 'doginvoice_llms_version', $version );
	doginvoice_llms_sync();
}
add_action( 'init', 'doginvoice_llms_sync_on_deploy', 30 );
