<?php
/**
 * ACF field group registrations for the front-page.php template.
 *
 * Fields are registered per section so front-page.php can be wired up
 * incrementally. All field keys are prefixed field_doginvoice_ to avoid
 * collisions with fields added elsewhere.
 *
 * @package doginvoice
 */

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

add_action( 'acf/init', 'doginvoice_acf_hero_fields' );
add_action( 'acf/init', 'doginvoice_acf_trust_fields' );
add_action( 'acf/init', 'doginvoice_acf_offer_fields' );
add_action( 'acf/init', 'doginvoice_acf_features_fields' );
add_action( 'acf/init', 'doginvoice_acf_payments_fields' );
add_action( 'acf/init', 'doginvoice_acf_why_us_fields' );
add_action( 'acf/init', 'doginvoice_acf_pricing_fields' );
add_action( 'acf/init', 'doginvoice_acf_integrations_fields' );
add_action( 'acf/init', 'doginvoice_acf_testimonials_fields' );
add_action( 'acf/init', 'doginvoice_acf_faq_fields' );
add_action( 'acf/init', 'doginvoice_acf_blog_fields' );
add_action( 'acf/init', 'doginvoice_acf_blog_page_fields' );
add_action( 'acf/init', 'doginvoice_acf_post_fields' );
add_action( 'acf/init', 'doginvoice_acf_notfound_fields' );
add_action( 'acf/init', 'doginvoice_acf_text_page_fields' );
add_action( 'acf/init', 'doginvoice_acf_contact_page_fields' );
add_action( 'acf/init', 'doginvoice_acf_changelog_entry_fields' );
// Po zebraniu sekcji strony głównej (funkcje wyżej) składa je w jedną grupę.
add_action( 'acf/init', 'doginvoice_acf_front_page_group', 20 );

/**
 * Sekcje strony głównej w kolejności, w jakiej widać je na stronie:
 * klucz grupy sekcji => nazwa zakładki w edycji strony głównej.
 *
 * Zmiana kolejności sekcji w front-page.php wymaga zmiany kolejności tutaj.
 *
 * @return array<string, string>
 */
function doginvoice_acf_front_tabs() {
	return array(
		'group_doginvoice_hero'         => '1. Góra strony (hero)',
		'group_doginvoice_trust'        => '2. Loga banków',
		'group_doginvoice_offer'        => '3. Co oferujemy',
		'group_doginvoice_features'     => '4. Wszystkie funkcje',
		'group_doginvoice_payments'     => '5. Płatności',
		'group_doginvoice_why_us'       => '6. Dlaczego Doginvoice?',
		'group_doginvoice_pricing'      => '7. Cennik',
		'group_doginvoice_integrations' => '8. Integracje',
		'group_doginvoice_testimonials' => '9. Opinie',
		'group_doginvoice_faq'          => '10. FAQ',
		'group_doginvoice_blog'         => '11. Blog',
	);
}

/**
 * Zapamiętuje pola jednej sekcji strony głównej zamiast rejestrować dla niej
 * osobną ramkę. Wywołana bez argumentu zwraca zebrane sekcje.
 *
 * @param array|null $group Definicja grupy pól sekcji.
 * @return array[] Zebrane sekcje: klucz grupy => definicja.
 */
function doginvoice_acf_front_section( $group = null ) {
	static $sections = array();

	if ( is_array( $group ) ) {
		$sections[ $group['key'] ] = $group;
	}

	return $sections;
}

/**
 * Jedna ramka „Strona główna” w edycji strony głównej: każda sekcja to
 * zakładka po lewej, w kolejności ze strony. Wcześniej każda sekcja miała
 * własną ramkę, a ich kolejność zależała od ustawień ekranu użytkownika.
 *
 * Klucze i nazwy pól się nie zmieniają, więc zapisane treści zostają.
 * Dawne zakładki wewnątrz sekcji („Nagłówek sekcji”, „Plany”…) są teraz
 * śródtytułami (styl: doginvoice_acf_front_admin_css()).
 */
function doginvoice_acf_front_page_group() {
	$sections = doginvoice_acf_front_section();
	$fields   = array();

	foreach ( doginvoice_acf_front_tabs() as $group_key => $tab_label ) {
		if ( empty( $sections[ $group_key ] ) ) {
			continue;
		}

		$slug     = str_replace( 'group_doginvoice_', '', $group_key );
		$fields[] = array(
			'key'       => 'field_doginvoice_front_tab_' . $slug,
			'label'     => $tab_label,
			'type'      => 'tab',
			'placement' => 'left',
		);

		foreach ( $sections[ $group_key ]['fields'] as $field ) {
			// Dawna zakładka wewnątrz sekcji staje się zwykłym śródtytułem:
			// zakładki ACF nie mogą być zagnieżdżone.
			if ( 'tab' === ( $field['type'] ?? '' ) ) {
				$field = array(
					'key'     => $field['key'],
					'label'   => $field['label'],
					'type'    => 'message',
					'message' => '',
					'wrapper' => array( 'class' => 'doginvoice-acf-subheading' ),
				);
			}
			$fields[] = $field;
		}
	}

	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_front_page',
			'title'       => 'Strona główna: treść sekcji (w kolejności ze strony)',
			'fields'      => $fields,
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 0,
			'position'    => 'acf_after_title',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Wszystkie sekcje strony głównej (front-page.php) w jednej ramce.',
		)
	);
}

/**
 * Hero section fields (front-page.php, <section class="hero">).
 */
function doginvoice_acf_hero_fields() {
	doginvoice_acf_front_section(
		array(
			'key'      => 'group_doginvoice_hero',
			'title'    => 'Front Page — Hero',
			'fields'   => array(
				array(
					'key'           => 'field_doginvoice_hero_title',
					'label'         => 'Nagłówek (H1)',
					'name'          => 'hero_title',
					'type'          => 'text',
					'default_value' => 'Panuj nad finansami firmy',
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_hero_subtitle',
					'label'         => 'Podtytuł',
					'name'          => 'hero_subtitle',
					'type'          => 'textarea',
					'instructions'  => 'Dozwolone proste tagi HTML: &lt;strong&gt;, &lt;br /&gt;. Reszta zostanie oczyszczona przy wyświetlaniu.',
					'default_value' => '<strong>Doginvoice</strong> pobiera faktury z KSeF, maila i zdjęć, sam je czyta i kategoryzuje.<br />Ty masz koszty, płatności i bilans w jednym widoku.',
					'rows'          => 4,
					'new_lines'     => '',
					'required'      => 1,
				),
				array(
					'key'   => 'field_doginvoice_hero_badge_tab',
					'label' => 'Znacznik ("3 min")',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_hero_badge_time',
					'label'         => 'Tekst znacznika',
					'name'          => 'hero_badge_time',
					'type'          => 'text',
					'default_value' => '3 min',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_doginvoice_hero_badge_caption',
					'label'         => 'Podpis znacznika',
					'name'          => 'hero_badge_caption',
					'type'          => 'text',
					'default_value' => 'Tyle zajmie Ci start',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_doginvoice_hero_cta_tab',
					'label' => 'Przyciski CTA',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_hero_cta_primary',
					'label'         => 'Przycisk główny',
					'name'          => 'hero_cta_primary',
					'type'          => 'link',
					'instructions'  => 'Np. "Załóż darmowe konto" → https://app.doginvoice.com/register',
					'return_format' => 'array',
					'default_value' => array(
						'title'  => 'Załóż darmowe konto',
						'url'    => 'https://app.doginvoice.com/register',
						'target' => '_blank',
					),
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_hero_cta_demo',
					'label'         => 'Przycisk "Zobacz demo"',
					'name'          => 'hero_cta_demo',
					'type'          => 'link',
					'instructions'  => 'URL powinien wskazywać na film (np. YouTube) — jest on otwierany w oknie modalnym, a nie w nowej karcie.',
					'return_format' => 'array',
					'default_value' => array(
						'title'  => 'Zobacz demo',
						'url'    => 'https://www.youtube.com/watch?v=pqiEXPHGjHw',
						'target' => '_blank',
					),
					'required'      => 1,
				),
				array(
					'key'   => 'field_doginvoice_hero_media_tab',
					'label' => 'Zrzuty ekranu',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_hero_media',
					'label'        => 'Grafiki hero',
					'name'         => 'hero_media',
					'type'         => 'group',
					'instructions' => 'Zrzuty ekranu wyświetlane w hero. Widok mobilny pokazuje się tylko na małych ekranach, pozostałe tworzą ułożoną w warstwy grafikę na desktopie.',
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_hero_media_mobile',
							'label'         => 'Widok mobilny',
							'name'          => 'mobile',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'required'      => 1,
						),
						array(
							'key'           => 'field_doginvoice_hero_media_main',
							'label'         => 'Główny zrzut ekranu (desktop)',
							'name'          => 'main',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'required'      => 1,
						),
						array(
							'key'           => 'field_doginvoice_hero_media_screen_1',
							'label'         => 'Zrzut ekranu #1',
							'name'          => 'screen_1',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
						),
						array(
							'key'           => 'field_doginvoice_hero_media_screen_2',
							'label'         => 'Zrzut ekranu #2',
							'name'          => 'screen_2',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
						),
						array(
							'key'           => 'field_doginvoice_hero_media_screen_3',
							'label'         => 'Zrzut ekranu #3',
							'name'          => 'screen_3',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
						),
						array(
							'key'           => 'field_doginvoice_hero_media_screen_4',
							'label'         => 'Zrzut ekranu #4',
							'name'          => 'screen_4',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
						),
						array(
							'key'           => 'field_doginvoice_hero_media_screen_5',
							'label'         => 'Zrzut ekranu #5',
							'name'          => 'screen_5',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'    => 0,
			'position'      => 'normal',
			'style'         => 'default',
			'active'        => true,
			'description'   => 'Treść sekcji Hero na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Trust bar / client logos fields (front-page.php, <section class="trust">).
 */
function doginvoice_acf_trust_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_trust',
			'title'       => 'Front Page — Loga banków',
			'fields'      => array(
				array(
					'key'           => 'field_doginvoice_trust_heading',
					'label'         => 'Mały nagłówek nad logotypami',
					'name'          => 'trust_heading',
					'type'          => 'text',
					'instructions'  => 'Opcjonalne. Zostaw puste, by nie pokazywać nagłówka.',
					'default_value' => 'Integracja z bankami',
				),
				// Galeria zamiast listy wierszy: miniatury w siatce, kolejność
				// zmienia się przeciąganiem. Starsze logotypy (pole „trust_logos”)
				// przenosi doginvoice_trust_migrate_gallery().
				array(
					'key'           => 'field_doginvoice_trust_gallery',
					'label'         => 'Logotypy banków',
					'name'          => 'trust_gallery',
					'type'          => 'gallery',
					'instructions'  => 'Logotypy przewijane w pasku pod górą strony. Przeciągnij miniaturę, żeby zmienić kolejność. Skrypt sam dokleja kopie, jeśli logotypów jest za mało, by wypełnić szerokość ekranu.',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'insert'        => 'append',
					'library'       => 'all',
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 1,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Logotypy klientów w pasku zaufania pod sekcją hero (front-page.php).',
		)
	);
}

/**
 * Offer grid fields (front-page.php, <section class="offer">).
 */
function doginvoice_acf_offer_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_offer',
			'title'       => 'Front Page — Oferta (grid)',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_offer_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_offer_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'offer_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_offer_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'offer_title',
					'type'  => 'text',
				),
				array(
					'key'  => 'field_doginvoice_offer_description',
					'label' => 'Opis',
					'name'  => 'offer_description',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_doginvoice_offer_items_tab',
					'label' => 'Elementy siatki',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_offer_items',
					'label'        => 'Elementy siatki (4)',
					'name'         => 'offer_items',
					'type'         => 'group',
					'instructions' => 'Animacje przypisane do każdego elementu są ustalone w kodzie szablonu — tu edytujesz tylko treść.',
					'sub_fields'   => array(
						array(
							'key'     => 'field_doginvoice_offer_item_1_title',
							'label'   => 'Element #1 — tytuł',
							'name'    => 'item_1_title',
							'type'    => 'text',
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_1_description',
							'label'   => 'Element #1 — opis',
							'name'    => 'item_1_description',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_2_title',
							'label'   => 'Element #2 — tytuł',
							'name'    => 'item_2_title',
							'type'    => 'text',
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_2_description',
							'label'   => 'Element #2 — opis',
							'name'    => 'item_2_description',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_3_title',
							'label'   => 'Element #3 — tytuł',
							'name'    => 'item_3_title',
							'type'    => 'text',
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_3_description',
							'label'   => 'Element #3 — opis',
							'name'    => 'item_3_description',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_4_title',
							'label'   => 'Element #4 — tytuł',
							'name'    => 'item_4_title',
							'type'    => 'text',
							'wrapper' => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_offer_item_4_description',
							'label'   => 'Element #4 — opis',
							'name'    => 'item_4_description',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => array( 'width' => '50' ),
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 2,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Oferta" (grid 4 elementów) na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Features carousel fields (front-page.php, <section class="features">).
 */
function doginvoice_acf_features_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_features',
			'title'       => 'Front Page — Wszystkie funkcje',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_features_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_features_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'features_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_features_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'features_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_features_items_tab',
					'label' => 'Funkcje',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_features_items',
					'label'        => 'Lista funkcji',
					'name'         => 'features_items',
					'type'         => 'repeater',
					'instructions' => 'Karuzela funkcji pod nagłówkiem sekcji. Skrypt sam dokleja kopie, jeśli funkcji jest za mało, by wypełnić szerokość ekranu.',
					'layout'       => 'block',
					'button_label' => 'Dodaj funkcję',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_features_item_icon',
							'label'         => 'Ikona',
							'name'          => 'icon',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'required'      => 1,
						),
						array(
							'key'      => 'field_doginvoice_features_item_title',
							'label'    => 'Tytuł',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'      => 'field_doginvoice_features_item_description',
							'label'    => 'Opis',
							'name'     => 'description',
							'type'     => 'textarea',
							'rows'     => 3,
							'required' => 1,
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 3,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Karuzela "Wszystkie funkcje" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Payments section fields (front-page.php, <section class="payments">).
 */
function doginvoice_acf_payments_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_payments',
			'title'       => 'Front Page — Płatności',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_payments_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_payments_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'payments_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_payments_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'payments_title',
					'type'  => 'text',
				),
				array(
					'key'  => 'field_doginvoice_payments_description',
					'label' => 'Opis',
					'name'  => 'payments_description',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_doginvoice_payments_cards_tab',
					'label' => 'Karty',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_payments_cards',
					'label'        => 'Karty płatności',
					'name'         => 'payments_cards',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj kartę',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_payments_card_icon',
							'label'         => 'Ikona (nad kartą)',
							'name'          => 'icon',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'required'      => 1,
						),
						array(
							'key'      => 'field_doginvoice_payments_card_badge',
							'label'    => 'Tekst odznaki karty',
							'name'     => 'badge',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'      => 'field_doginvoice_payments_card_title',
							'label'    => 'Tytuł',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'      => 'field_doginvoice_payments_card_description',
							'label'    => 'Opis',
							'name'     => 'description',
							'type'     => 'textarea',
							'rows'     => 3,
							'required' => 1,
						),
						array(
							'key'          => 'field_doginvoice_payments_card_list',
							'label'        => 'Lista punktów',
							'name'         => 'list_items',
							'type'         => 'textarea',
							'instructions' => 'Jedna pozycja listy na linię.',
							'rows'         => 5,
							'required'     => 1,
						),
						array(
							'key'           => 'field_doginvoice_payments_card_media',
							'label'         => 'Grafika (po prawej)',
							'name'          => 'media',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'required'      => 1,
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 4,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Płatności" (karty obraz + tekst) na stronie głównej (front-page.php).',
		)
	);
}

/**
 * "Dlaczego DogInvoice?" section fields (front-page.php, <section class="why-us">).
 *
 * Icons are uploaded as SVG files through the "Ikona" image field (SVG
 * uploads are enabled in inc/template-functions.php).
 */
function doginvoice_acf_why_us_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_why_us',
			'title'       => 'Front Page — Dlaczego Doginvoice?',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_why_us_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_why_us_badge',
					'label'         => 'Tekst odznaki (badge)',
					'name'          => 'why_us_badge',
					'type'          => 'text',
					'default_value' => 'Dlaczego Doginvoice?',
				),
				array(
					'key'           => 'field_doginvoice_why_us_title',
					'label'         => 'Nagłówek (H2)',
					'name'          => 'why_us_title',
					'type'          => 'text',
					'default_value' => 'Nie jesteśmy kolejną apką od faktur',
				),
				array(
					'key'   => 'field_doginvoice_why_us_items_tab',
					'label' => 'Kafelki',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_why_us_items',
					'label'        => 'Kafelki',
					'name'         => 'why_us_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj kafelek',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_why_us_item_icon',
							'label'         => 'Ikona (SVG)',
							'name'          => 'icon',
							'type'          => 'image',
							'instructions'  => 'Wgraj plik SVG, np. z src/assets/images/why-us/ w motywie, albo własną ikonę w tym samym stylu (48×48, linia #171717).',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'mime_types'    => 'svg',
							'required'      => 1,
						),
						array(
							'key'      => 'field_doginvoice_why_us_item_title',
							'label'    => 'Tytuł',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'          => 'field_doginvoice_why_us_item_description',
							'label'        => 'Opis',
							'name'         => 'description',
							'type'         => 'textarea',
							'instructions' => 'Można używać linków, np. &lt;a href="..."&gt;tekst&lt;/a&gt;, oraz &lt;strong&gt;, &lt;br /&gt;. Reszta zostanie oczyszczona przy wyświetlaniu.',
							'rows'         => 3,
							'new_lines'    => '',
							'required'     => 1,
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 5,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Dlaczego Doginvoice?" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Pricing section fields (front-page.php, <section class="pricing">).
 *
 * The pricing detail modal (template-parts/front-page/pricing-modal.php)
 * needs no fields of its own — pricing.js reads it straight out of the
 * rendered plan cards' DOM/data attributes at runtime.
 */
function doginvoice_acf_pricing_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_pricing',
			'title'       => 'Front Page — Cennik',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_pricing_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_pricing_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'pricing_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_pricing_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'pricing_title',
					'type'  => 'text',
				),
				array(
					'key'  => 'field_doginvoice_pricing_description',
					'label' => 'Opis',
					'name'  => 'pricing_description',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_pricing_plans_tab',
					'label' => 'Plany',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_pricing_plans',
					'label'        => 'Plany cenowe',
					'name'         => 'pricing_plans',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj plan',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'      => 'field_doginvoice_pricing_plan_title',
							'label'    => 'Nazwa planu',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_doginvoice_pricing_plan_featured',
							'label'    => 'Plan wyróżniony ("Popularny")',
							'name'     => 'is_featured',
							'type'     => 'true_false',
							'ui'       => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_price_monthly',
							'label'        => 'Cena miesięczna (PLN, netto)',
							'name'         => 'price_monthly',
							'type'         => 'number',
							'instructions' => 'Zostaw puste, jeśli plan nie ma stałej ceny (np. "Indywidualnie") — wtedy liczy się pole "Tekst zamiast ceny" obok.',
							'wrapper'      => array( 'width' => '25' ),
						),
						array(
							'key'      => 'field_doginvoice_pricing_plan_price_yearly',
							'label'    => 'Cena roczna (PLN/mies., netto)',
							'name'     => 'price_yearly',
							'type'     => 'number',
							'wrapper'  => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_price_text',
							'label'        => 'Tekst zamiast ceny',
							'name'         => 'price_text',
							'type'         => 'text',
							'instructions' => 'Używane tylko, gdy cena miesięczna jest pusta, np. "Indywidualnie".',
							'wrapper'      => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_note',
							'label'        => 'Notka pod ceną',
							'name'         => 'note',
							'type'         => 'text',
							'instructions' => 'Np. "na zawsze darmowy". Zostaw puste, by nic nie pokazywać.',
							'wrapper'      => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_show_more_link',
							'label'        => 'Pokaż link "Zobacz więcej" (otwiera modal)',
							'name'         => 'show_more_link',
							'type'         => 'true_false',
							'ui'           => 1,
							'wrapper'      => array( 'width' => '50' ),
						),
						array(
							'key'     => 'field_doginvoice_pricing_plan_cta_label',
							'label'   => 'Tekst przycisku CTA',
							'name'    => 'cta_label',
							'type'    => 'text',
							'required' => 1,
							'wrapper' => array( 'width' => '25' ),
						),
						array(
							'key'     => 'field_doginvoice_pricing_plan_cta_url',
							'label'   => 'Link przycisku CTA',
							'name'    => 'cta_url',
							'type'    => 'text',
							'required' => 1,
							'wrapper' => array( 'width' => '25' ),
						),
						array(
							'key'          => 'field_doginvoice_pricing_plan_features',
							'label'        => 'Funkcje w planie',
							'name'         => 'features',
							'type'         => 'repeater',
							'layout'       => 'table',
							'button_label' => 'Dodaj funkcję',
							'min'          => 1,
							'sub_fields'   => array(
								array(
									'key'      => 'field_doginvoice_pricing_plan_feature_title',
									'label'    => 'Funkcja',
									'name'     => 'title',
									'type'     => 'text',
									'required' => 1,
								),
								array(
									'key'          => 'field_doginvoice_pricing_plan_feature_description',
									'label'        => 'Opis (dymek info)',
									'name'         => 'description',
									'type'         => 'text',
									'instructions' => 'Opcjonalne. Jeśli wypełnione, przy funkcji pojawi się ikonka z dymkiem informacyjnym.',
								),
							),
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 6,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Cennik" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Integrations section fields (front-page.php, <section class="integrations">).
 *
 * The decorative background graphic and center-circle glow SVGs are pure
 * design chrome, not content, so they stay hardcoded in the template.
 */
function doginvoice_acf_integrations_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_integrations',
			'title'       => 'Front Page — Integracje',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_integrations_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_integrations_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'integrations_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_integrations_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'integrations_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_integrations_items_tab',
					'label' => 'Integracje',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_integrations_items',
					'label'        => 'Lista integracji',
					'name'         => 'integrations_items',
					'type'         => 'repeater',
					'instructions' => 'Karuzela logotypów integracji. Skrypt sam dokleja kopie, jeśli jest ich za mało, by wypełnić szerokość ekranu.',
					'layout'       => 'table',
					'button_label' => 'Dodaj integrację',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'           => 'field_doginvoice_integrations_item_logo',
							'label'         => 'Logo',
							'name'          => 'logo',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
							'required'      => 1,
						),
						array(
							'key'      => 'field_doginvoice_integrations_item_name',
							'label'    => 'Nazwa',
							'name'     => 'name',
							'type'     => 'text',
							'required' => 1,
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 7,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Integracje" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Domyślny tekst paska pod opiniami.
 *
 * @return string
 */
function doginvoice_testimonials_proof_default() {
	return 'Ponad <strong>400 przedsiębiorców</strong> przetwarza u nas <strong>50&nbsp;000 faktur</strong> miesięcznie.';
}

/**
 * Zdjęcia do paska pod opiniami: galeria ze strony głównej albo pliki
 * z src/assets/images/avatars.
 *
 * @return array[] Wiersze z kluczem „url”.
 */
function doginvoice_testimonials_proof_avatars() {
	$front_id = (int) get_option( 'page_on_front' );
	$gallery  = $front_id && function_exists( 'get_field' ) ? (array) get_field( 'testimonials_proof_avatars', $front_id ) : array();
	$avatars  = array();

	foreach ( $gallery as $image ) {
		$url = $image['sizes']['thumbnail'] ?? ( $image['url'] ?? '' );
		if ( $url ) {
			$avatars[] = array( 'url' => $url );
		}
	}

	if ( $avatars ) {
		return $avatars;
	}

	$files = glob( get_template_directory() . '/src/assets/images/avatars/*.{jpg,jpeg,png,webp}', GLOB_BRACE );
	foreach ( (array) $files as $file ) {
		$avatars[] = array( 'url' => doginvoice_asset_url( '/src/assets/images/avatars/' . basename( $file ) ) );
	}

	return $avatars;
}

/**
 * Pasek „Zaufało nam…”: kółka ze zdjęciami i tekst. Pod opiniami
 * i w górnej sekcji strony głównej; treść z zakładki „9. Opinie”.
 *
 * @param string $variant Pusty tekst (pod opiniami) albo 'hero'.
 */
function doginvoice_social_proof( $variant = '' ) {
	$front_id = (int) get_option( 'page_on_front' );
	$text     = $front_id && function_exists( 'get_field' ) ? get_field( 'testimonials_proof_text', $front_id ) : null;

	if ( null === $text || false === $text ) {
		$text = doginvoice_testimonials_proof_default();
	}

	if ( '' === trim( (string) $text ) ) {
		return;
	}

	$avatars = doginvoice_testimonials_proof_avatars();
	$is_hero = 'hero' === $variant;
	?>
	<div
		class="testimonials-proof<?php echo $is_hero ? ' testimonials-proof--hero' : ''; ?>"
		data-aos="fade-up"
		<?php echo $is_hero ? 'data-aos-delay="100" data-aos-anchor=".hero"' : ''; ?>>
		<?php if ( $avatars ) : ?>
			<div class="testimonials-proof-avatars" aria-hidden="true">
				<?php foreach ( $avatars as $avatar ) : ?>
					<img
						class="testimonials-proof-avatar"
						src="<?php echo esc_url( $avatar['url'] ); ?>"
						alt=""
						width="44"
						height="44"
						<?php echo $is_hero ? '' : 'loading="lazy"'; ?> />
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p class="testimonials-proof-text typography--body-<?php echo $is_hero ? 'sm' : 'md'; ?>" data-remove-orphans>
			<?php echo wp_kses( $text, array( 'strong' => array(), 'b' => array(), 'br' => array() ) ); ?>
		</p>
	</div>
	<?php
}

/**
 * Testimonials section fields (front-page.php, <section class="testimonials">).
 *
 * Avatar initials are derived from the name and the avatar color cycles
 * through the 4 CSS variants in the template — neither needs its own field.
 */
function doginvoice_acf_testimonials_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_testimonials',
			'title'       => 'Front Page — Opinie',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_testimonials_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_testimonials_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'testimonials_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_testimonials_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'testimonials_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_testimonials_items_tab',
					'label' => 'Opinie',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_testimonials_items',
					'label'        => 'Lista opinii',
					'name'         => 'testimonials_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj opinię',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'      => 'field_doginvoice_testimonials_item_name',
							'label'    => 'Imię i nazwisko',
							'name'     => 'name',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'      => 'field_doginvoice_testimonials_item_company',
							'label'    => 'Firma',
							'name'     => 'company',
							'type'     => 'text',
							'required' => 1,
							'wrapper'  => array( 'width' => '50' ),
						),
						array(
							'key'           => 'field_doginvoice_testimonials_item_rating',
							'label'         => 'Ocena (1–5)',
							'name'          => 'rating',
							'type'          => 'number',
							'min'           => 1,
							'max'           => 5,
							'default_value' => 5,
							'required'      => 1,
							'wrapper'       => array( 'width' => '50' ),
						),
						array(
							'key'          => 'field_doginvoice_testimonials_item_body',
							'label'        => 'Treść opinii',
							'name'         => 'body',
							'type'         => 'textarea',
							'instructions' => 'Jeden akapit na linię.',
							'rows'         => 5,
							'required'     => 1,
						),
					),
				),
				array(
					'key'   => 'field_doginvoice_testimonials_proof_tab',
					'label' => 'Pasek „Zaufało nam”',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_doginvoice_testimonials_proof_text',
					'label'         => 'Tekst obok zdjęć',
					'name'          => 'testimonials_proof_text',
					'type'          => 'textarea',
					'rows'          => 2,
					'new_lines'     => '',
					'default_value' => doginvoice_testimonials_proof_default(),
					'instructions'  => 'Liczby można pogrubić znacznikiem &lt;strong&gt;. Pasek jest pod opiniami i w górnej sekcji strony (pod przyciskami). Puste pole ukrywa go w obu miejscach.',
				),
				array(
					'key'           => 'field_doginvoice_testimonials_proof_avatars',
					'label'         => 'Zdjęcia (kółka z twarzami)',
					'name'          => 'testimonials_proof_avatars',
					'type'          => 'gallery',
					'return_format' => 'array',
					'preview_size'  => 'thumbnail',
					'library'       => 'all',
					'max'           => 8,
					'mime_types'    => 'jpg, jpeg, png, webp',
					'instructions'  => 'Kwadratowe zdjęcia twarzy, najlepiej 4–6. Gdy pole jest puste, pasek pokazuje zdjęcia z motywu (src/assets/images/avatars).',
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 8,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "Opinie" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * FAQ section fields (front-page.php, <section class="faq">).
 *
 * Each category's anchor id (used to link the nav buttons to their panel)
 * is slugified from its title in the template, so there's no separate
 * "ID" field an editor could mistype or duplicate.
 */
function doginvoice_acf_faq_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_faq',
			'title'       => 'Front Page — FAQ',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_faq_content_tab',
					'label' => 'Nagłówek sekcji',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_doginvoice_faq_badge',
					'label' => 'Tekst odznaki (badge)',
					'name'  => 'faq_badge',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_faq_title',
					'label' => 'Nagłówek (H2)',
					'name'  => 'faq_title',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_faq_categories_tab',
					'label' => 'Kategorie i pytania',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_doginvoice_faq_categories',
					'label'        => 'Kategorie',
					'name'         => 'faq_categories',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj kategorię',
					'min'          => 1,
					'sub_fields'   => array(
						array(
							'key'      => 'field_doginvoice_faq_category_title',
							'label'    => 'Nazwa kategorii',
							'name'     => 'title',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'          => 'field_doginvoice_faq_category_items',
							'label'        => 'Pytania',
							'name'         => 'items',
							'type'         => 'repeater',
							'layout'       => 'block',
							'button_label' => 'Dodaj pytanie',
							'min'          => 1,
							'sub_fields'   => array(
								array(
									'key'      => 'field_doginvoice_faq_item_question',
									'label'    => 'Pytanie',
									'name'     => 'question',
									'type'     => 'text',
									'required' => 1,
								),
								array(
									'key'          => 'field_doginvoice_faq_item_answer',
									'label'        => 'Odpowiedź',
									'name'         => 'answer',
									'type'         => 'textarea',
									'instructions' => 'Jeden akapit na linię.',
									'rows'         => 4,
									'required'     => 1,
								),
								array(
									'key'          => 'field_doginvoice_faq_item_on_front',
									'label'        => 'Pokaż na stronie głównej',
									'name'         => 'on_front',
									'type'         => 'true_false',
									'instructions' => 'Najlepiej 6–8 pytań. Wszystkie są na podstronie FAQ.',
									'ui'           => 1,
								),
							),
						),
					),
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 9,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja "FAQ" na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Fields for the 404.php template.
 *
 * A 404 response has no underlying Post/Page object to attach fields to,
 * so this content lives on a dedicated ACF Options Page instead of a
 * per-post field group.
 */
function doginvoice_acf_notfound_fields() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		acf_add_options_page(
			array(
				'page_title' => 'Strona 404',
				'menu_title' => 'Strona 404',
				'menu_slug'  => 'doginvoice-404',
				'capability' => 'edit_posts',
				'icon_url'   => 'dashicons-warning',
				'position'   => 60,
			)
		);
	}

	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_notfound',
			'title'       => 'Strona 404',
			'fields'      => array(
				array(
					'key'           => 'field_doginvoice_notfound_title',
					'label'         => 'Nagłówek',
					'name'          => 'notfound_title',
					'type'          => 'text',
					'default_value' => 'Strona nie istnieje',
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_notfound_subtitle',
					'label'         => 'Podtytuł',
					'name'          => 'notfound_subtitle',
					'type'          => 'textarea',
					'instructions'  => 'Dozwolone proste tagi HTML: &lt;strong&gt;, &lt;br /&gt;.',
					'default_value' => 'Link, którego szukasz, jest nieaktualny albo został przeniesiony. Wróć na stronę główną i kontynuuj z <strong>Doginvoice</strong>.',
					'rows'          => 3,
					'required'      => 1,
				),
				array(
					'key'           => 'field_doginvoice_notfound_button_label',
					'label'         => 'Tekst przycisku',
					'name'          => 'notfound_button_label',
					'type'          => 'text',
					'default_value' => 'Wróć na stronę główną',
					'required'      => 1,
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'doginvoice-404',
					),
				),
			),
			'active'      => true,
			'description' => 'Treść strony błędu 404 (404.php). Przycisk zawsze prowadzi na stronę główną.',
		)
	);
}

/**
 * Selected posts on the front page (template-parts/front-page/blog.php).
 */
function doginvoice_acf_blog_fields() {
	doginvoice_acf_front_section(
		array(
			'key'         => 'group_doginvoice_blog',
			'title'       => 'Front Page — Blog',
			'fields'      => array(
				array(
					'key'           => 'field_doginvoice_blog_badge',
					'label'         => 'Tekst odznaki (badge)',
					'name'          => 'blog_badge',
					'type'          => 'text',
					'default_value' => 'Blog',
				),
				array(
					'key'           => 'field_doginvoice_blog_title',
					'label'         => 'Nagłówek (H2)',
					'name'          => 'blog_title',
					'type'          => 'text',
					'default_value' => 'Poradniki, które oszczędzają godziny',
				),
				array(
					'key'           => 'field_doginvoice_blog_description',
					'label'         => 'Opis',
					'name'          => 'blog_description',
					'type'          => 'textarea',
					'rows'          => 3,
					'default_value' => 'Faktury, KSeF i automatyzacje opisane tak, żeby dało się je wdrożyć.',
				),
				array(
					'key'           => 'field_doginvoice_blog_posts',
					'label'         => 'Wybrane wpisy',
					'name'          => 'blog_posts',
					'type'          => 'relationship',
					'instructions'  => 'Kolejność na liście jest kolejnością na stronie głównej. Puste pole pokazuje 3 najnowsze wpisy.',
					'post_type'     => array( 'post' ),
					'filters'       => array( 'search' ),
					'return_format' => 'object',
					'min'           => 0,
					'max'           => 3,
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'  => 10,
			'position'    => 'normal',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Sekcja bloga na stronie głównej (front-page.php).',
		)
	);
}

/**
 * Heading fields for the blog listing page (template-blog.php).
 */
function doginvoice_acf_blog_page_fields() {
	acf_add_local_field_group(
		array(
			'key'      => 'group_doginvoice_blog_page',
			'title'    => 'Lista wpisów',
			'fields'   => array(
				array(
					'key'          => 'field_doginvoice_blog_page_display_title',
					'label'        => 'Tytuł wyświetlany',
					'name'         => 'display_title',
					'type'         => 'text',
					'instructions' => 'Opcjonalne. Zastępuje nazwę strony w nagłówku. Zostaw puste, by pokazać nazwę strony.',
				),
				array(
					'key'           => 'field_doginvoice_blog_page_badge',
					'label'         => 'Tekst odznaki (badge)',
					'name'          => 'blog_page_badge',
					'type'          => 'text',
					'instructions'  => 'Opcjonalne, np. "WIEDZA". Zostaw puste, by nie pokazywać odznaki.',
					'default_value' => 'Wiedza',
				),
				array(
					'key'           => 'field_doginvoice_blog_page_lead',
					'label'         => 'Lead (wstęp pod tytułem)',
					'name'          => 'blog_page_lead',
					'type'          => 'textarea',
					'instructions'  => 'Opcjonalne. Wstęp pod tytułem listy.',
					'rows'          => 3,
					'default_value' => 'Poradniki o fakturach, KSeF i automatyzacji, które da się wdrożyć od razu.',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-blog.php',
					),
				),
			),
			'active'   => true,
			'description' => 'Odznaka i lead nad listą wpisów (template-blog.php).',
		)
	);
}

/**
 * Cover image for a single post (single.php).
 */
function doginvoice_acf_post_fields() {
	acf_add_local_field_group(
		array(
			'key'      => 'group_doginvoice_post',
			'title'    => 'Wpis',
			'fields'   => array(
				array(
					'key'           => 'field_doginvoice_post_cover',
					'label'         => 'Okładka',
					'name'          => 'post_cover',
					'type'          => 'image',
					'instructions'  => 'Pokazywane jako główne zdjęcie na stronie wpisu.',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
			'menu_order'  => 0,
			'position'    => 'side',
			'style'       => 'default',
			'active'      => true,
			'description' => 'Okładka wpisu (single.php).',
		)
	);
}

/**
 * Heading fields for the text-page template (template-text.php).
 */
function doginvoice_acf_text_page_fields() {
	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_text_page',
			'title'       => 'Nagłówek strony',
			'fields'      => array(
				array(
					'key'          => 'field_doginvoice_page_display_title',
					'label'        => 'Tytuł wyświetlany',
					'name'         => 'display_title',
					'type'         => 'text',
					'instructions' => 'Opcjonalne. Zastępuje nazwę strony w nagłówku. Zostaw puste, by pokazać nazwę strony.',
				),
				array(
					'key'          => 'field_doginvoice_page_badge',
					'label'        => 'Tekst odznaki (badge)',
					'name'         => 'page_badge',
					'type'         => 'text',
					'instructions' => 'Opcjonalne, np. "REGULAMIN". Zostaw puste, by nie pokazywać odznaki.',
				),
				array(
					'key'          => 'field_doginvoice_page_lead',
					'label'        => 'Lead (wstęp pod tytułem)',
					'name'         => 'page_lead',
					'type'         => 'textarea',
					'instructions' => 'Opcjonalne. Dozwolone proste tagi HTML: &lt;strong&gt;, &lt;br /&gt;, &lt;a&gt;. Zostaw puste, by nie pokazywać leadu.',
					'rows'         => 4,
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-text.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-contact.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-changelog.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-pricing.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-integrations.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-faq.php',
					),
				),
			),
			'active'      => true,
			'description' => 'Odznaka, tytuł wyświetlany i lead nad treścią (template-text.php, template-contact.php, template-changelog.php, template-pricing.php, template-integrations.php, template-faq.php).',
		)
	);
}

/**
 * Company details and form shortcode for the contact template (template-contact.php).
 */
function doginvoice_acf_contact_page_fields() {
	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_contact_page',
			'title'       => 'Kontakt: dane firmy i formularz',
			'fields'      => array(
				array(
					'key'   => 'field_doginvoice_contact_company_name',
					'label' => 'Nazwa firmy',
					'name'  => 'contact_company_name',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_doginvoice_contact_email',
					'label' => 'E-mail',
					'name'  => 'contact_email',
					'type'  => 'email',
				),
				array(
					'key'          => 'field_doginvoice_contact_phone',
					'label'        => 'Telefon',
					'name'         => 'contact_phone',
					'type'         => 'text',
					'instructions' => 'W formacie wyświetlanym, np. "+48 123 456 789".',
				),
				array(
					'key'          => 'field_doginvoice_contact_hours',
					'label'        => 'Godziny pracy',
					'name'         => 'contact_hours',
					'type'         => 'textarea',
					'instructions' => 'Opcjonalne, np. "Pon.–pt. 9:00–17:00". Każda linia to osobny wiersz.',
					'rows'         => 2,
				),
				array(
					'key'          => 'field_doginvoice_contact_company_address',
					'label'        => 'Adres',
					'name'         => 'contact_company_address',
					'type'         => 'textarea',
					'instructions' => 'Każda linia to osobny wiersz.',
					'rows'         => 3,
				),
				array(
					'key'          => 'field_doginvoice_contact_company_ids',
					'label'        => 'Dane rejestrowe',
					'name'         => 'contact_company_ids',
					'type'         => 'textarea',
					'instructions' => 'Np. NIP, REGON, KRS. Każda linia to osobny wiersz.',
					'rows'         => 3,
				),
				array(
					'key'           => 'field_doginvoice_contact_form_title',
					'label'         => 'Nagłówek nad formularzem',
					'name'          => 'contact_form_title',
					'type'          => 'text',
					'default_value' => 'Napisz do nas',
				),
				array(
					'key'          => 'field_doginvoice_contact_form_shortcode',
					'label'        => 'Shortcode formularza',
					'name'         => 'contact_form_shortcode',
					'type'         => 'text',
					'instructions' => 'Skopiuj z wp-admin > Contact > Contact Forms, np. [contact-form-7 id="abc1234" title="Kontakt"].',
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-contact.php',
					),
				),
			),
			'menu_order'  => 1,
			'active'      => true,
			'description' => 'Dane kontaktowe i formularz CF7 (template-contact.php).',
		)
	);
}

/**
 * Version and change type for changelog entries (inc/changelog.php).
 */
function doginvoice_acf_changelog_entry_fields() {
	acf_add_local_field_group(
		array(
			'key'         => 'group_doginvoice_changelog_entry',
			'title'       => 'Szczegóły zmiany',
			'fields'      => array(
				array(
					'key'            => 'field_doginvoice_changelog_date',
					'label'          => 'Data zmiany',
					'name'           => 'changelog_date',
					'type'           => 'date_picker',
					'instructions'   => 'Data wyświetlana na stronie i kolejność wpisów. Po zapisaniu ustawia datę publikacji wpisu.',
					'display_format' => 'j F Y',
					'return_format'  => 'Y-m-d',
					'first_day'      => 1,
				),
				array(
					'key'          => 'field_doginvoice_changelog_version',
					'label'        => 'Wersja',
					'name'         => 'changelog_version',
					'type'         => 'text',
					'instructions' => 'Opcjonalne, np. "v2.4.0".',
				),
				array(
					'key'           => 'field_doginvoice_changelog_type',
					'label'         => 'Typ zmian',
					'name'          => 'changelog_type',
					'type'          => 'checkbox',
					'instructions'  => 'Zaznacz wszystkie, które pasują.',
					'choices'       => doginvoice_changelog_types(),
					'default_value' => array( 'nowosc' ),
					'layout'        => 'vertical',
					'return_format' => 'value',
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'changelog',
					),
				),
			),
			'position'    => 'side',
			'active'      => true,
			'description' => 'Wersja i typ zmian wpisu changelogu (template-changelog.php).',
		)
	);
}

/**
 * Wygląd śródtytułów wewnątrz zakładek strony głównej w panelu.
 */
function doginvoice_acf_front_admin_css() {
	echo '<style>
		.acf-field.doginvoice-acf-subheading { background: #f0f0f1; border-top: 1px solid #c3c4c7; padding-top: 10px; padding-bottom: 10px; }
		.acf-field.doginvoice-acf-subheading > .acf-label { margin: 0; }
		.acf-field.doginvoice-acf-subheading > .acf-label label { margin: 0; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
		.acf-field.doginvoice-acf-subheading > .acf-input { display: none; }
	</style>';
}
add_action( 'acf/input/admin_head', 'doginvoice_acf_front_admin_css' );

/**
 * Logotypy banków na stronie głównej (galeria „trust_gallery”). Dopóki
 * galeria jest pusta, zwraca logotypy ze starej listy wierszy „trust_logos”,
 * żeby pasek nie zniknął przed przeniesieniem danych.
 *
 * @return array[] Obrazki w formacie tablicy ACF.
 */
function doginvoice_trust_logos() {
	$gallery = array_filter( (array) get_field( 'trust_gallery' ) );

	if ( $gallery ) {
		return array_values( $gallery );
	}

	$post_id = get_the_ID();
	$logos   = array();
	$count   = (int) get_post_meta( $post_id, 'trust_logos', true );

	for ( $i = 0; $i < $count; $i++ ) {
		$image_id = (int) get_post_meta( $post_id, 'trust_logos_' . $i . '_logo', true );
		$image    = $image_id ? acf_get_attachment( $image_id ) : null;
		if ( $image ) {
			$logos[] = $image;
		}
	}

	return $logos;
}

/**
 * Jednorazowo przenosi logotypy banków ze starej listy wierszy do galerii.
 * Stare dane zostają w bazie nietknięte.
 */
function doginvoice_trust_migrate_gallery() {
	if ( get_option( 'doginvoice_trust_gallery_migrated' ) ) {
		return;
	}

	$front_id = (int) get_option( 'page_on_front' );
	if ( ! $front_id ) {
		return;
	}

	if ( ! get_post_meta( $front_id, 'trust_gallery', true ) ) {
		$ids   = array();
		$count = (int) get_post_meta( $front_id, 'trust_logos', true );

		for ( $i = 0; $i < $count; $i++ ) {
			$image_id = (int) get_post_meta( $front_id, 'trust_logos_' . $i . '_logo', true );
			if ( $image_id ) {
				$ids[] = $image_id;
			}
		}

		if ( $ids ) {
			update_field( 'field_doginvoice_trust_gallery', $ids, $front_id );
		}
	}

	update_option( 'doginvoice_trust_gallery_migrated', 1 );
}
add_action( 'acf/init', 'doginvoice_trust_migrate_gallery', 30 );
