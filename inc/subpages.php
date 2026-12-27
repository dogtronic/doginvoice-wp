<?php
/**
 * Podstrony Cennik, Integracje i FAQ oraz profile marki w danych strukturalnych.
 *
 * Cennik (template-pricing.php) i Integracje (template-integrations.php) to
 * osobne adresy dla treści, która wcześniej była tylko sekcją strony głównej.
 * Plany, grafika integracji i FAQ pochodzą z pól strony głównej, więc
 * edytuje się je w jednym miejscu. Opisy integracji są w
 * doginvoice_integration_groups().
 *
 * @package doginvoice
 */

/**
 * Oficjalne profile Doginvoice. Trafiają do „sameAs” w danych strukturalnych
 * (Yoast i stopka), żeby Google i czaty AI łączyły je z marką.
 *
 * @return string[]
 */
function doginvoice_social_profiles() {
	return array(
		'https://www.linkedin.com/company/145365201/',
		'https://www.facebook.com/profile.php?id=61594852624894',
		'https://www.instagram.com/doginvoice/',
	);
}

add_filter( 'wpseo_schema_organization_social_profiles', 'doginvoice_social_profiles' );

/**
 * Podstrony tworzone przez motyw: szablon => dane strony.
 *
 * „parent” (opcjonalnie) to szablon strony nadrzędnej. „heading” i „lead”
 * (opcjonalnie) trafiają do pól „Nagłówek strony”.
 *
 * @return array[]
 */
function doginvoice_subpages() {
	return array(
		'template-pricing.php'      => array(
			'slug'        => 'cennik',
			'title'       => 'Cennik',
			'heading'     => 'Cennik Doginvoice',
			'lead'        => 'Zacznij za darmo i przejdź na wyższy plan, gdy faktur zacznie przybywać. Ceny netto, bez umowy i bez okresu wypowiedzenia.',
			'seo_title'   => 'Cennik Doginvoice: faktury z KSeF i płatności od 0 zł',
			'description' => 'Plany Doginvoice: darmowy Starter, Professional i Business. Sprawdź limity faktur z KSeF i OCR, liczbę firm na koncie oraz ceny netto.',
		),
		'template-integrations.php' => array(
			'slug'        => 'integracje',
			'title'       => 'Integracje',
			'heading'     => 'Integracje Doginvoice',
			'lead'        => 'Doginvoice pobiera faktury z KSeF, poczty i programów do faktur, sprawdza płatności w banku, a dokumenty układa na Twoim Dysku Google.',
			'seo_title'   => 'Integracje Doginvoice: KSeF, banki, Fakturownia, inFakt, wFirma',
			'description' => 'Z czym łączy się Doginvoice: KSeF, Gmail, Fakturownia, inFakt, wFirma, BaseLinker, Apilo, banki, Dysk Google i publiczne API.',
		),
		'template-faq.php'          => array(
			'slug'        => 'faq',
			'title'       => 'FAQ',
			'heading'     => 'Pytania i odpowiedzi',
			'lead'        => 'Jak działa Doginvoice, skąd bierze faktury i jak łączy się z KSeF i bankiem. Nie ma tu Twojego pytania? Napisz do nas na czacie.',
			'seo_title'   => 'FAQ Doginvoice: KSeF, faktury, bank i bezpieczeństwo',
			'description' => 'Odpowiedzi na pytania o Doginvoice: pobieranie faktur z KSeF, połączenie z bankiem, bezpieczeństwo danych, kilka firm na koncie i współpraca z księgową.',
		),
		'page-doginvoice-box-instrukcja.php' => array(
			'parent'      => 'page-doginvoice-box.php', // szablon strony nadrzędnej: /box/manual/
			'slug'        => 'manual',
			'title'       => 'Instrukcja',
			'seo_title'   => 'Instrukcja Doginvoice Box: uruchomienie i obsługa',
			'description' => 'Jak podłączyć Doginvoice Box do Wi-Fi i konta, co pokazują ekrany i kolory diody, jak zapłacić kodem QR i co zrobić, gdy coś nie działa.',
		),
	);
}

/**
 * Adres podstrony z danym szablonem albo pusty tekst, gdy jej nie ma.
 *
 * @param string $template Plik szablonu, np. 'template-pricing.php'.
 * @return string
 */
function doginvoice_subpage_url( $template ) {
	static $urls = array();

	if ( isset( $urls[ $template ] ) ) {
		return $urls[ $template ];
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
		)
	);

	if ( ! $pages ) {
		return '';
	}

	$urls[ $template ] = get_permalink( $pages[0] );

	return $urls[ $template ];
}

/**
 * Zakłada każdą podstronę z doginvoice_subpages() jeden raz. Jeśli strona
 * o danym adresie już jest, dostaje tylko szablon. Usuniętej strony motyw nie
 * odtwarza: opcja doginvoice_subpages_created to lista założonych szablonów
 * (dawniej 1, czyli Cennik i Integracje). Podstrona, której strony nadrzędnej
 * jeszcze nie ma, czeka na nią i nie trafia na listę.
 */
function doginvoice_ensure_subpages() {
	$created = get_option( 'doginvoice_subpages_created', array() );
	if ( ! is_array( $created ) ) {
		$created = $created ? array( 'template-pricing.php', 'template-integrations.php' ) : array();
	}

	$missing = array_diff_key( doginvoice_subpages(), array_flip( $created ) );
	if ( ! $missing ) {
		return;
	}

	foreach ( $missing as $template => $subpage ) {
		$parent_id = 0;
		$path      = $subpage['slug'];

		if ( ! empty( $subpage['parent'] ) ) {
			$parents = get_posts(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'meta_key'       => '_wp_page_template',
					'meta_value'     => $subpage['parent'],
				)
			);
			if ( ! $parents ) {
				continue;
			}

			$parent_id = (int) $parents[0];
			$path      = get_page_uri( $parent_id ) . '/' . $path;
		}

		$created[] = $template;
		$existing  = get_page_by_path( $path );

		if ( $existing && 'page' === $existing->post_type ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => $subpage['title'],
				'post_name'   => $subpage['slug'],
				'post_status' => 'publish',
				'post_parent' => $parent_id,
			)
		);

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}

		update_post_meta( $page_id, '_wp_page_template', $template );

		// Tytuł i opis dla Google (Yoast). Do zmiany w edycji strony.
		update_post_meta( $page_id, '_yoast_wpseo_title', $subpage['seo_title'] );
		update_post_meta( $page_id, '_yoast_wpseo_metadesc', $subpage['description'] );

		if ( function_exists( 'update_field' ) && isset( $subpage['heading'], $subpage['lead'] ) ) {
			update_field( 'field_doginvoice_page_display_title', $subpage['heading'], $page_id );
			update_field( 'field_doginvoice_page_lead', $subpage['lead'], $page_id );
		}
	}

	update_option( 'doginvoice_subpages_created', array_values( array_unique( $created ) ) );
}
add_action( 'init', 'doginvoice_ensure_subpages', 20 );

/**
 * Nagłówek podstrony: okruszki, H1 i lead z pól „Nagłówek strony”.
 */
function doginvoice_subpage_hero() {
	$badge = get_field( 'page_badge' );
	$lead  = get_field( 'page_lead' );
	?>
	<?php doginvoice_breadcrumbs(); ?>
	<header class="subpage-hero">
		<?php if ( $badge ) : ?>
			<span class="badge badge--light" data-aos="fade-up">
				<span class="badge-text"><?php echo esc_html( $badge ); ?></span>
			</span>
		<?php endif; ?>
		<h1 id="subpage-title" class="subpage-hero-title typography--h2" data-remove-orphans data-aos="fade-up">
			<?php echo esc_html( doginvoice_page_heading() ); ?>
		</h1>
		<?php if ( $lead ) : ?>
			<p class="subpage-hero-lead typography--body-lg" data-remove-orphans data-aos="fade-up">
				<?php echo wp_kses_post( $lead ); ?>
			</p>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Opisy integracji na podstronie Integracje, w grupach.
 *
 * „logos” to nazwy integracji ze strony głównej (pole „Integracje”), z których
 * kafelek bierze logotypy. „icon” to plik z src/assets/images/swiper/ dla
 * kafelków bez logo marki.
 *
 * @return array[]
 */
function doginvoice_integration_groups() {
	return array(
		array(
			'title'       => 'Skąd Doginvoice pobiera faktury',
			'description' => 'Faktury kosztowe i przychodowe z kilku źródeł trafiają na jeden pulpit.',
			'items'       => array(
				array(
					'title'       => 'KSeF',
					'logos'       => array( 'KSeF' ),
					'description' => 'Faktury z Krajowego Systemu e-Faktur pobierają się same, a XML zamienia się w czytelny PDF. Wystarczy bezpłatny token z KSeF, certyfikat kwalifikowany nie jest potrzebny.',
				),
				array(
					'title'       => 'E-mail i Gmail',
					'logos'       => array( 'E-mail' ),
					'description' => 'Wysyłasz faktury na dedykowany adres @doginvoice albo Doginvoice sam czyta Twoją skrzynkę. Załączniki trafiają do systemu automatycznie.',
				),
				array(
					'title'       => 'Fakturownia, inFakt, wFirma, iFirma',
					'logos'       => array( 'Fakturownia', 'Infakt', 'wFirma', 'iFirma' ),
					'description' => 'Zostajesz przy programie, w którym pracujesz. Faktury z niego trafiają do Doginvoice razem z pozostałymi.',
				),
				array(
					'title'       => 'BaseLinker i Apilo',
					'logos'       => array( 'BaseLinker', 'Apilo' ),
					'description' => 'Faktury ze sklepu internetowego pobierają się automatycznie i lądują na tym samym pulpicie co faktury z KSeF i poczty.',
				),
			),
		),
		array(
			'title'       => 'Bank i płatności',
			'description' => 'Doginvoice sprawdza na wyciągu, które faktury są opłacone, a które czekają.',
			// Pod kafelkami pasek z logotypami banków ze strony głównej.
			'after'       => 'trust',
			'items'       => array(
				array(
					'title'       => 'Połączenie z bankiem',
					'icon'        => 'docment-bank.svg',
					'description' => 'Łączymy się przez Kontomatik, pośrednika wpisanego do rejestru AISP prowadzonego przez KNF. Mamy wyłącznie odczyt historii transakcji. Dostępne w planach płatnych.',
				),
				array(
					'title'       => 'Wyciągi MT940 i CSV',
					'icon'        => 'doc-download.svg',
					'description' => 'Wgrywasz wyciąg z dowolnego banku, a system sam dopasowuje wpłaty do faktur.',
				),
				array(
					'title'       => 'Koszyk przelewów',
					'icon'        => 'basket.svg',
					'description' => 'Kilka faktur, jeden plik do banku: ING, mBank, Nest Bank i banki spółdzielcze, także split payment.',
				),
			),
		),
		array(
			'title'       => 'Archiwum i własne systemy',
			'description' => 'Dokumenty zostają u Ciebie, a dane możesz przekazać dalej.',
			'items'       => array(
				array(
					'title'       => 'Dysk Google',
					'logos'       => array( 'Dysk Google' ),
					'description' => 'Faktury układają się w folderach według roku i miesiąca na Twoim Dysku Google. Folder udostępniasz księgowej jednym linkiem.',
				),
				array(
					'title'       => 'Publiczne API',
					'icon'        => 'public-api.svg',
					'description' => 'Generujesz klucze API i łączysz Doginvoice z własnymi systemami, np. magazynowym lub księgowym. Dostęp do API jest w planach Professional i Business.',
					'link_label'  => 'Dokumentacja API',
					'link_url'    => 'https://api.doginvoice.com/api/v1/docs',
				),
			),
		),
	);
}

/**
 * Logotypy integracji ze strony głównej: nazwa małymi literami => obrazek ACF.
 * Jedno źródło z sekcją „Integracje”, więc logo podmienia się w jednym miejscu.
 *
 * @return array[]
 */
function doginvoice_integration_logos() {
	static $logos = null;

	if ( null !== $logos ) {
		return $logos;
	}

	$logos    = array();
	$front_id = (int) get_option( 'page_on_front' );
	$items    = $front_id && function_exists( 'get_field' ) ? (array) get_field( 'integrations_items', $front_id ) : array();

	foreach ( $items as $item ) {
		$name = trim( (string) ( $item['name'] ?? '' ) );
		if ( '' !== $name && ! empty( $item['logo']['url'] ) ) {
			$logos[ mb_strtolower( $name ) ] = $item['logo'];
		}
	}

	return $logos;
}

/**
 * Logotypy albo ikona na górze kafelka integracji.
 *
 * @param array $item Kafelek z doginvoice_integration_groups().
 */
function doginvoice_integration_card_media( $item ) {
	$available = doginvoice_integration_logos();
	$images    = array();

	foreach ( (array) ( $item['logos'] ?? array() ) as $name ) {
		$logo = $available[ mb_strtolower( $name ) ] ?? null;
		if ( $logo ) {
			$images[] = array(
				'url'    => $logo['url'],
				'alt'    => $name,
				'width'  => $logo['width'] ?? '',
				'height' => $logo['height'] ?? '',
			);
		}
	}

	if ( ! $images && ! empty( $item['icon'] ) ) {
		$images[] = array(
			'url'    => doginvoice_asset_url( '/src/assets/images/swiper/' . $item['icon'] ),
			'alt'    => '',
			'width'  => 48,
			'height' => 48,
			'icon'   => true,
		);
	}

	if ( ! $images ) {
		return;
	}
	?>
	<span class="subpage-card-logos">
		<?php foreach ( $images as $image ) : ?>
			<img
				class="subpage-card-logo<?php echo empty( $image['icon'] ) ? '' : ' subpage-card-logo--icon'; ?>"
				src="<?php echo esc_url( $image['url'] ); ?>"
				alt="<?php echo esc_attr( $image['alt'] ); ?>"
				<?php if ( $image['width'] && $image['height'] ) : ?>
					width="<?php echo esc_attr( $image['width'] ); ?>"
					height="<?php echo esc_attr( $image['height'] ); ?>"
				<?php endif; ?>
				loading="lazy" />
		<?php endforeach; ?>
	</span>
	<?php
}
