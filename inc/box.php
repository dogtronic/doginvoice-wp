<?php
/**
 * Doginvoice Box: funkcje landing page'a urządzenia.
 *
 * 1. doginvoice_box_outline() — wstawianie rysunków konturowych SVG.
 * 2. Podgląd strony przy udostępnianiu (Open Graph).
 *
 * Wtyczka „Open Graph” bierze domyślnie tytuł strony i obrazek wyróżniający.
 * Landing Boxa dostaje własny tytuł, opis i grafikę 1200×630
 * (src/assets/images/box/og-doginvoice-box.jpg — jest na niej cena,
 * więc po zmianie ceny trzeba ją wygenerować na nowo).
 *
 * @package doginvoice
 */

/**
 * Zwraca rysunek konturowy Boxa jako inline SVG (kolor linii ustawia CSS).
 *
 * @param string $file  Nazwa pliku w src/assets/images/box/.
 * @param string $class Klasa nadawana elementowi <svg>.
 * @return string Kod SVG bez prologu XML i sztywnych wymiarów.
 */
function doginvoice_box_outline( $file, $class ) {
	$svg = @file_get_contents( get_template_directory() . '/src/assets/images/box/' . $file );
	if ( ! $svg ) {
		return '';
	}

	$svg = preg_replace(
		array( '/<\?xml[^>]*\?>\s*/', '/<svg /', '/\s(width|height)="[\d.]+"/' ),
		array( '', '<svg class="' . esc_attr( $class ) . '" data-box-inview aria-hidden="true" focusable="false" ', '' ),
		$svg,
		1
	);

	// pathLength="1" pozwala „dorysować” każdą linię tą samą animacją CSS,
	// niezależnie od jej długości (stroke-dashoffset 1 → 0).
	return str_replace( '<path ', '<path pathLength="1" ', $svg );
}

/**
 * Adres obrazu Boxa do udostępniania (1200×630), z wersją z daty pliku.
 *
 * @return string
 */
function doginvoice_box_og_image() {
	return doginvoice_asset_url( '/src/assets/images/box/og-doginvoice-box.jpg' );
}

// Yoast: obraz z motywu zamiast ustawionego w polach strony, żeby cena na nim
// zmieniała się razem z motywem. Tytuł i opis zostają z pól Yoast.
add_filter(
	'wpseo_opengraph_image',
	function ( $url ) {
		return is_page_template( 'page-doginvoice-box.php' ) ? doginvoice_box_og_image() : $url;
	}
);

add_filter(
	'opengraph_metadata',
	function ( $metadata ) {
		if ( ! is_page_template( 'page-doginvoice-box.php' ) ) {
			return $metadata;
		}

		$metadata['og:title']       = 'Doginvoice Box – klient zapłacił? Usłyszysz „ka-ching”';
		$metadata['og:description'] = 'Mały ekran na biurko, który pokazuje wpłaty, faktury z KSeF, terminy i wynik miesiąca.';
		$metadata['og:image']       = array( doginvoice_box_og_image() );
		$metadata['og:type']        = 'product';
		$metadata['twitter:card']   = 'summary_large_image';

		return $metadata;
	}
);

/**
 * Adres filmu lub dźwięku Boxa w Cloudflare R2 (bucket „doginvoice-media”,
 * domena media.doginvoice.com).
 *
 * Serwer strony wysyła większe pliki bez Content-Length i bez obsługi żądań
 * zakresowych (Range), przez co Safari na iPhonie nie odtwarza z niego wideo.
 * R2 odpowiada poprawnie. Plik w motywie zostaje źródłem: po jego podmianie
 * trzeba wgrać go ponownie pod tę samą nazwę:
 *
 *   npx wrangler r2 object put doginvoice-media/box/<nazwa> --file <plik> --remote
 *
 * Parametr „v” (data lokalnego pliku) omija cache po podmianie.
 *
 * @param string $name Nazwa pliku w R2, w katalogu box/.
 * @param string $path Ścieżka pliku źródłowego względem katalogu motywu.
 * @return string
 */
function doginvoice_box_media_url( $name, $path ) {
	$url  = 'https://media.doginvoice.com/box/' . $name;
	$file = get_template_directory() . $path;

	return file_exists( $file ) ? add_query_arg( 'v', (string) filemtime( $file ), $url ) : $url;
}

/**
 * Adres strony Doginvoice Box (strona z szablonem page-doginvoice-box.php).
 * Szukany po szablonie, nie po slugu, żeby zmiana adresu w WP adminie
 * nie psuła linków w motywie.
 *
 * @return string
 */
function doginvoice_box_page_url() {
	static $url = null;
	if ( null === $url ) {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-doginvoice-box.php',
				'number'     => 1,
			)
		);
		$url   = $pages ? get_permalink( $pages[0] ) : home_url( '/doginvoice-box/' );
	}
	return $url;
}

/**
 * Oferta Doginvoice Box: jedyne miejsce, w którym zmienia się cenę i dostawę.
 * Korzystają z niej landing (page-doginvoice-box.php) i strona podziękowania
 * (page-doginvoice-box-dziekujemy.php).
 *
 * Przedsprzedaż (249 zł) skończyła się 27.12.2026, od 28.12.2026 cena
 * regularna. 30 dni na zwrot zatwierdzone 15.11.2026.
 * Cena planu Professional wg template-parts/partner-program/product.php.
 *
 * @return array
 */
function doginvoice_box_offer() {
	return array(
		'price'         => 349,           // zł
		'plan_price'    => doginvoice_pricing_2027() ? '99 zł netto' : '75 zł netto', // Professional w planie rocznym, miesięcznie (inc/pricing.php)
		'return_days'   => 30,
		// Plakietka oferty i dane produktu (page-doginvoice-box.php): wysyłka
		// i zwrot bezpłatne, dostawa 1–2 dni robocze, zwrot paczką.
		'shipping_cost' => 0,
		'delivery_days' => array( 1, 2 ),
	);
}

// Strona podziękowania po zakupie nie powinna trafić do wyszukiwarek.
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_page_template( 'page-doginvoice-box-dziekujemy.php' ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}
);
