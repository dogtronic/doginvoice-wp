<?php
/**
 * Instrukcja Doginvoice Box (page-doginvoice-box-instrukcja.php, /box/manual/).
 *
 * 1. doginvoice_box_manual_sections() — sekcje, ich kotwice i kolejność.
 * 2. doginvoice_box_manual_image() — grafiki z src/assets/images/box-manual/.
 * 3. Obraz przy udostępnianiu (Open Graph) i nazwa Boxa w okruszkach.
 *
 * @package doginvoice
 */

/**
 * Sekcje instrukcji: kotwica => tytuł. Z tej listy powstaje spis treści
 * i nagłówki sekcji; treść jest w template-parts/box-manual/<kotwica>.php.
 *
 * @return string[]
 */
function doginvoice_box_manual_sections() {
	return array(
		'budowa'        => 'Budowa',
		'uruchomienie'  => 'Pierwsze uruchomienie',
		'obsluga'       => 'Podstawy obsługi',
		'pulpit'        => 'Pulpit',
		'naleznosci'    => 'Należności i płatności',
		'platnosc'      => 'Opłacanie faktur',
		'powiadomienia' => 'Powiadomienia',
		'dioda'         => 'Kolory diody',
		'noc'           => 'Noc, poranek i wygaszacz',
		'ustawienia'    => 'Ustawienia',
		'aktualizacje'  => 'Aktualizacje i reset',
		'problemy'      => 'Rozwiązywanie problemów',
	);
}

/**
 * Wypisuje grafikę instrukcji.
 *
 * Nazwa z „.svg” to jeden plik, nazwa bez rozszerzenia to para plików WebP
 * w dwóch szerokościach (<nazwa>-<szerokość>.webp).
 *
 * @param string $name Nazwa grafiki, np. 'ekran-wifi' albo 'dioda.svg'.
 * @param string $alt  Tekst alternatywny.
 * @param array  $args 'sizes' (atrybut sizes) i 'lazy' (domyślnie true).
 */
function doginvoice_box_manual_image( $name, $alt, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'sizes' => '(min-width: 1280px) 440px, (min-width: 640px) 560px, 92vw',
			'lazy'  => true,
		)
	);
	$dir  = '/src/assets/images/box-manual/';

	// Nazwa => szerokości plików, wymiary większego z nich.
	$raster = array(
		'box-przod'    => array( array( 800, 1600 ), 1600, 1000 ),
		'pulpit-opis'  => array( array( 840, 1680 ), 1680, 1152 ),
		'telefon-wifi' => array( array( 390, 780 ), 780, 1168 ),
	);
	$vector = array(
		'budowa-lewa.svg'      => array( 1704, 1154 ),
		'budowa-tyl.svg'       => array( 1675, 1239 ),
		'dioda.svg'            => array( 1401, 315 ),
		'gest-dotknij.svg'     => array( 280, 200 ),
		'gest-przesun.svg'     => array( 280, 200 ),
		'gest-przytrzymaj.svg' => array( 280, 200 ),
	);

	$responsive = '';
	if ( isset( $vector[ $name ] ) ) {
		list( $width, $height ) = $vector[ $name ];

		$src = doginvoice_asset_url( $dir . $name );
	} else {
		list( $files, $width, $height ) = $raster[ $name ] ?? array( array( 720, 1440 ), 1440, 960 );

		$srcset = array();
		foreach ( $files as $file_width ) {
			$src      = doginvoice_asset_url( $dir . $name . '-' . $file_width . '.webp' );
			$srcset[] = $src . ' ' . $file_width . 'w';
		}
		$responsive = sprintf( ' srcset="%s" sizes="%s"', esc_attr( implode( ', ', $srcset ) ), esc_attr( $args['sizes'] ) );
	}

	printf(
		'<img src="%s"%s alt="%s" width="%d" height="%d"%s />',
		esc_url( $src ),
		$responsive, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapowane wyżej.
		esc_attr( $alt ),
		(int) $width,
		(int) $height,
		$args['lazy'] ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"'
	);
}

/**
 * Wypisuje zrzut ekranu Boxa w ramce, opcjonalnie z podpisem.
 *
 * @param string $name    Nazwa grafiki, np. 'ekran-wifi'.
 * @param string $alt     Tekst alternatywny.
 * @param string $caption Podpis pod grafiką.
 */
function doginvoice_box_manual_screen( $name, $alt, $caption = '' ) {
	echo '<figure class="box-manual-screen">';
	doginvoice_box_manual_image( $name, $alt );
	if ( $caption ) {
		echo '<figcaption>' . esc_html( $caption ) . '</figcaption>';
	}
	echo '</figure>';
}

/**
 * Adres obrazu instrukcji do udostępniania (1200×630).
 *
 * @return string
 */
function doginvoice_box_manual_og_image() {
	return doginvoice_asset_url( '/src/assets/images/box-manual/og-instrukcja-box.jpg' );
}

// Yoast: obraz do udostępniania. Tytuł i opis są w polach Yoast strony.
add_action(
	'wpseo_add_opengraph_images',
	function ( $images ) {
		if ( ! is_page_template( 'page-doginvoice-box-instrukcja.php' ) ) {
			return;
		}

		$images->add_image(
			array(
				'url'    => doginvoice_box_manual_og_image(),
				'width'  => 1200,
				'height' => 630,
				'type'   => 'image/jpeg',
			)
		);
	}
);

// Wtyczka „Open Graph” (por. inc/box.php): te same dane, gdy jest włączona.
add_filter(
	'opengraph_metadata',
	function ( $metadata ) {
		if ( ! is_page_template( 'page-doginvoice-box-instrukcja.php' ) ) {
			return $metadata;
		}

		$subpage = doginvoice_subpages()['page-doginvoice-box-instrukcja.php'];

		$metadata['og:title']       = $subpage['seo_title'];
		$metadata['og:description'] = $subpage['description'];
		$metadata['og:image']       = array( doginvoice_box_manual_og_image() );
		$metadata['twitter:card']   = 'summary_large_image';

		return $metadata;
	}
);

/**
 * Okruszki instrukcji: strona nadrzędna nazywa się w WordPressie „Box”,
 * a w okruszkach ma pełną nazwę „Doginvoice Box”.
 */
function doginvoice_box_manual_breadcrumbs() {
	$parent_id = (int) wp_get_post_parent_id( get_queried_object_id() );
	$rename    = static function ( $title, $post_id = 0 ) use ( $parent_id ) {
		return $parent_id && (int) $post_id === $parent_id ? 'Doginvoice Box' : $title;
	};

	add_filter( 'the_title', $rename, 10, 2 );
	doginvoice_breadcrumbs();
	remove_filter( 'the_title', $rename, 10 );
}

// To samo w okruszkach Yoast (dane strukturalne dla wyszukiwarek). Yoast pomija
// stronę nadrzędną, dopóki nie zbuduje swojego indeksu, więc w razie potrzeby
// jest dodawana.
add_filter(
	'wpseo_breadcrumb_links',
	function ( $links ) {
		$parent_id = (int) wp_get_post_parent_id( get_queried_object_id() );
		if ( ! $parent_id || ! is_page_template( 'page-doginvoice-box-instrukcja.php' ) ) {
			return $links;
		}

		$box = array(
			'url'  => get_permalink( $parent_id ),
			'text' => 'Doginvoice Box',
			'id'   => $parent_id,
		);

		foreach ( $links as $index => $link ) {
			if ( (int) ( $link['id'] ?? 0 ) === $parent_id ) {
				$links[ $index ] = $box;
				return $links;
			}
		}

		array_splice( $links, -1, 0, array( $box ) );

		return $links;
	}
);
