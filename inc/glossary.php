<?php
/**
 * Słowniczek KSeF: typ wpisu „Słowniczek KSeF”, lista haseł pod
 * /slowniczek-ksef/ i osobna strona każdego hasła (/slowniczek-ksef/haslo/).
 *
 * Hasła edytuje się w panelu (wp-admin > Słowniczek KSeF): tytuł to nazwa
 * pojęcia, zajawka to krótka definicja, treść to rozwinięcie, a pola „Hasło
 * słowniczka” (ACF) to inne nazwy, podstawa prawna, pytania, powiązane hasła
 * i źródła. Startowe hasła pochodzą z inc/glossary-terms.php i zakładają się
 * same po wdrożeniu.
 *
 * Szablony: archive-ksef_term.php (lista), single-ksef_term.php (hasło).
 * Style: src/scss/_glossary.scss, filtr listy: src/js/glossary.js.
 *
 * @package doginvoice
 */

const DOGINVOICE_GLOSSARY_POST_TYPE = 'ksef_term';
const DOGINVOICE_GLOSSARY_TAXONOMY  = 'ksef_term_category';
const DOGINVOICE_GLOSSARY_SLUG      = 'slowniczek-ksef';

/**
 * Rejestruje typ wpisu i kategorie haseł.
 */
function doginvoice_glossary_register() {
	register_post_type(
		DOGINVOICE_GLOSSARY_POST_TYPE,
		array(
			'labels'       => array(
				'name'          => 'Słowniczek KSeF',
				'singular_name' => 'Hasło słowniczka',
				'menu_name'     => 'Słowniczek KSeF',
				'add_new'       => 'Dodaj hasło',
				'add_new_item'  => 'Dodaj hasło słowniczka',
				'edit_item'     => 'Edytuj hasło',
				'new_item'      => 'Nowe hasło',
				'view_item'     => 'Zobacz hasło',
				'search_items'  => 'Szukaj haseł',
				'not_found'     => 'Brak haseł',
				'all_items'     => 'Wszystkie hasła',
			),
			'public'       => true,
			'has_archive'  => DOGINVOICE_GLOSSARY_SLUG,
			'rewrite'      => array(
				'slug'       => DOGINVOICE_GLOSSARY_SLUG,
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-book-alt',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'revisions' ),
		)
	);

	register_taxonomy(
		DOGINVOICE_GLOSSARY_TAXONOMY,
		DOGINVOICE_GLOSSARY_POST_TYPE,
		array(
			'labels'            => array(
				'name'          => 'Kategorie haseł',
				'singular_name' => 'Kategoria haseł',
				'menu_name'     => 'Kategorie',
				'add_new_item'  => 'Dodaj kategorię',
				'edit_item'     => 'Edytuj kategorię',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'doginvoice_glossary_register' );

/**
 * Pola hasła w edytorze.
 */
function doginvoice_glossary_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_doginvoice_ksef_term',
			'title'    => 'Hasło słowniczka',
			'fields'   => array(
				array(
					'key'          => 'field_doginvoice_ksef_aka',
					'label'        => 'Inaczej',
					'name'         => 'ksef_aka',
					'type'         => 'text',
					'instructions' => 'Inne nazwy tego pojęcia, po przecinku.',
				),
				array(
					'key'          => 'field_doginvoice_ksef_legal',
					'label'        => 'Podstawa prawna',
					'name'         => 'ksef_legal',
					'type'         => 'text',
					'instructions' => 'Np. „art. 106gb ust. 1 ustawy o VAT”. Puste pole nie wyświetla się.',
				),
				array(
					'key'          => 'field_doginvoice_ksef_note',
					'label'        => 'W Doginvoice',
					'name'         => 'ksef_note',
					'type'         => 'textarea',
					'rows'         => 3,
					'instructions' => 'Jedno–dwa zdania o tym, jak to pojęcie wygląda w Doginvoice. Puste pole nie wyświetla się.',
				),
				array(
					'key'          => 'field_doginvoice_ksef_faq',
					'label'        => 'Najczęstsze pytania',
					'name'         => 'ksef_faq',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Dodaj pytanie',
					'sub_fields'   => array(
						array(
							'key'   => 'field_doginvoice_ksef_faq_question',
							'label' => 'Pytanie',
							'name'  => 'question',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_doginvoice_ksef_faq_answer',
							'label' => 'Odpowiedź',
							'name'  => 'answer',
							'type'  => 'textarea',
							'rows'  => 3,
						),
					),
				),
				array(
					'key'           => 'field_doginvoice_ksef_related',
					'label'         => 'Powiązane pojęcia',
					'name'          => 'ksef_related',
					'type'          => 'relationship',
					'post_type'     => array( DOGINVOICE_GLOSSARY_POST_TYPE ),
					'filters'       => array( 'search' ),
					'return_format' => 'id',
				),
				array(
					'key'          => 'field_doginvoice_ksef_sources',
					'label'        => 'Źródła',
					'name'         => 'ksef_sources',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Dodaj źródło',
					'sub_fields'   => array(
						array(
							'key'   => 'field_doginvoice_ksef_source_label',
							'label' => 'Nazwa',
							'name'  => 'label',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_doginvoice_ksef_source_url',
							'label' => 'Adres',
							'name'  => 'url',
							'type'  => 'url',
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => DOGINVOICE_GLOSSARY_POST_TYPE,
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'doginvoice_glossary_fields' );

/**
 * Adres listy haseł.
 *
 * @return string
 */
function doginvoice_glossary_url() {
	return (string) get_post_type_archive_link( DOGINVOICE_GLOSSARY_POST_TYPE );
}

/**
 * Zamienia treść hasła z inc/glossary-terms.php na bloki edytora.
 *
 * @param array $body Lista bloków: [ 'h2'|'p'|'ul'|'table', ... ].
 * @return string
 */
function doginvoice_glossary_blocks( $body ) {
	$html = array();

	foreach ( (array) $body as $block ) {
		$type = $block[0] ?? '';

		if ( 'h2' === $type ) {
			$html[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $block[1] ) . "</h2>\n<!-- /wp:heading -->";
		} elseif ( 'p' === $type ) {
			$html[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $block[1] ) . "</p>\n<!-- /wp:paragraph -->";
		} elseif ( 'ul' === $type ) {
			$items = '';
			foreach ( (array) $block[1] as $item ) {
				$items .= "<!-- wp:list-item -->\n<li>" . esc_html( $item ) . "</li>\n<!-- /wp:list-item -->";
			}
			$html[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $items . "</ul>\n<!-- /wp:list -->";
		} elseif ( 'table' === $type ) {
			$head = '';
			foreach ( (array) $block[1] as $cell ) {
				$head .= '<th>' . esc_html( $cell ) . '</th>';
			}
			$rows = '';
			foreach ( (array) $block[2] as $row ) {
				$rows .= '<tr>';
				foreach ( (array) $row as $cell ) {
					$rows .= '<td>' . esc_html( $cell ) . '</td>';
				}
				$rows .= '</tr>';
			}
			$html[] = "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><thead><tr>" . $head . '</tr></thead><tbody>' . $rows . "</tbody></table></figure>\n<!-- /wp:table -->";
		}
	}

	return implode( "\n\n", $html );
}

/**
 * Zakłada startowe hasła z inc/glossary-terms.php. Każde hasło powstaje raz:
 * lista założonych adresów jest w opcji doginvoice_glossary_seeded, więc hasło
 * usunięte w panelu nie wraca, a zmienione nie jest nadpisywane.
 */
function doginvoice_glossary_seed() {
	$file    = __DIR__ . '/glossary-terms.php';
	$version = (string) filemtime( $file );

	if ( get_option( 'doginvoice_glossary_version' ) === $version ) {
		return;
	}

	$terms   = require $file;
	$seeded  = (array) get_option( 'doginvoice_glossary_seeded', array() );
	$created = array();

	foreach ( $terms as $slug => $term ) {
		if ( in_array( $slug, $seeded, true ) ) {
			continue;
		}

		$seeded[] = $slug;

		if ( get_page_by_path( $slug, OBJECT, DOGINVOICE_GLOSSARY_POST_TYPE ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => DOGINVOICE_GLOSSARY_POST_TYPE,
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $term['title'],
				'post_excerpt' => $term['excerpt'],
				'post_content' => doginvoice_glossary_blocks( $term['body'] ),
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		$created[ $slug ] = $post_id;

		wp_set_object_terms( $post_id, $term['category'], DOGINVOICE_GLOSSARY_TAXONOMY );

		// Tytuł i opis dla Google (Yoast). Do zmiany w edycji hasła.
		update_post_meta( $post_id, '_yoast_wpseo_title', $term['seo'] . ' | Doginvoice' );
		update_post_meta( $post_id, '_yoast_wpseo_metadesc', $term['excerpt'] );

		if ( function_exists( 'update_field' ) ) {
			update_field( 'field_doginvoice_ksef_aka', $term['aka'], $post_id );
			update_field( 'field_doginvoice_ksef_legal', $term['legal'], $post_id );
			update_field( 'field_doginvoice_ksef_note', $term['note'], $post_id );

			$faq = array();
			foreach ( $term['faq'] as $row ) {
				$faq[] = array(
					'question' => $row[0],
					'answer'   => $row[1],
				);
			}
			update_field( 'field_doginvoice_ksef_faq', $faq, $post_id );

			$sources = array();
			foreach ( $term['sources'] as $row ) {
				$sources[] = array(
					'label' => $row[0],
					'url'   => $row[1],
				);
			}
			update_field( 'field_doginvoice_ksef_sources', $sources, $post_id );
		}
	}

	// Powiązania dopiero teraz, gdy wszystkie hasła już istnieją.
	if ( function_exists( 'update_field' ) ) {
		foreach ( $created as $slug => $post_id ) {
			$related = array();
			foreach ( $terms[ $slug ]['related'] as $related_slug ) {
				$related_post = get_page_by_path( $related_slug, OBJECT, DOGINVOICE_GLOSSARY_POST_TYPE );
				if ( $related_post ) {
					$related[] = $related_post->ID;
				}
			}
			update_field( 'field_doginvoice_ksef_related', $related, $post_id );
		}
	}

	update_option( 'doginvoice_glossary_seeded', $seeded );
	update_option( 'doginvoice_glossary_version', $version );

	// Nowy typ wpisu potrzebuje odświeżenia reguł adresów.
	flush_rewrite_rules( false );
}
add_action( 'init', 'doginvoice_glossary_seed', 25 );

/**
 * Lista haseł pokazuje wszystkie pojęcia naraz, alfabetycznie.
 *
 * @param WP_Query $query Zapytanie.
 */
function doginvoice_glossary_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( DOGINVOICE_GLOSSARY_POST_TYPE ) ) {
		return;
	}

	$query->set( 'posts_per_page', -1 );
	$query->set( 'orderby', 'title' );
	$query->set( 'order', 'ASC' );
}
add_action( 'pre_get_posts', 'doginvoice_glossary_archive_query' );

/**
 * Wszystkie opublikowane hasła, ułożone alfabetycznie po polsku.
 *
 * @return WP_Post[]
 */
function doginvoice_glossary_terms() {
	$posts = get_posts(
		array(
			'post_type'      => DOGINVOICE_GLOSSARY_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		)
	);

	$collator = class_exists( 'Collator' ) ? new Collator( 'pl_PL' ) : null;

	usort(
		$posts,
		static function ( $a, $b ) use ( $collator ) {
			return $collator
				? $collator->compare( $a->post_title, $b->post_title )
				: strcasecmp( remove_accents( $a->post_title ), remove_accents( $b->post_title ) );
		}
	);

	return $posts;
}

/**
 * Nazwa kategorii hasła albo pusty tekst.
 *
 * @param int $post_id ID hasła.
 * @return string
 */
function doginvoice_glossary_category( $post_id ) {
	$categories = get_the_terms( $post_id, DOGINVOICE_GLOSSARY_TAXONOMY );

	return ( $categories && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
}

/**
 * Tytuł strony z listą haseł dla Google.
 *
 * @param string $title Tytuł z Yoast.
 * @return string
 */
function doginvoice_glossary_seo_title( $title ) {
	return is_post_type_archive( DOGINVOICE_GLOSSARY_POST_TYPE )
		? 'Słowniczek KSeF: pojęcia wyjaśnione prostym językiem | Doginvoice'
		: $title;
}
add_filter( 'wpseo_title', 'doginvoice_glossary_seo_title' );
add_filter( 'wpseo_opengraph_title', 'doginvoice_glossary_seo_title' );

/**
 * Opis strony z listą haseł dla Google.
 *
 * @param string $description Opis z Yoast.
 * @return string
 */
function doginvoice_glossary_seo_description( $description ) {
	return is_post_type_archive( DOGINVOICE_GLOSSARY_POST_TYPE )
		? 'Numer KSeF, token, UPO, FA(3), tryb offline24 i inne pojęcia Krajowego Systemu e-Faktur. Krótkie definicje, przykłady i odpowiedzi na najczęstsze pytania.'
		: $description;
}
add_filter( 'wpseo_metadesc', 'doginvoice_glossary_seo_description' );
add_filter( 'wpseo_opengraph_desc', 'doginvoice_glossary_seo_description' );

/**
 * Dane strukturalne hasła: DefinedTerm i, jeśli są pytania, FAQPage.
 *
 * @param int   $post_id ID hasła.
 * @param array $faq     Pytania z pola ksef_faq.
 */
function doginvoice_glossary_term_schema( $post_id, $faq ) {
	$graph = array(
		array(
			'@type'            => 'DefinedTerm',
			'@id'              => get_permalink( $post_id ) . '#term',
			'name'             => get_the_title( $post_id ),
			'description'      => get_the_excerpt( $post_id ),
			'url'              => get_permalink( $post_id ),
			'inDefinedTermSet' => array(
				'@type' => 'DefinedTermSet',
				'@id'   => doginvoice_glossary_url() . '#glossary',
				'name'  => 'Słowniczek KSeF',
				'url'   => doginvoice_glossary_url(),
			),
		),
	);

	$aka = array_filter( array_map( 'trim', explode( ',', (string) get_field( 'ksef_aka', $post_id ) ) ) );
	if ( $aka ) {
		$graph[0]['alternateName'] = array_values( $aka );
	}

	$questions = array();
	foreach ( (array) $faq as $row ) {
		if ( empty( $row['question'] ) || empty( $row['answer'] ) ) {
			continue;
		}
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $row['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $row['answer'],
			),
		);
	}

	if ( $questions ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => $questions,
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>';
}

/**
 * Dane strukturalne listy haseł: DefinedTermSet.
 *
 * @param WP_Post[] $terms Hasła.
 */
function doginvoice_glossary_set_schema( $terms ) {
	$items = array();
	foreach ( $terms as $term ) {
		$items[] = array(
			'@type'       => 'DefinedTerm',
			'name'        => $term->post_title,
			'description' => $term->post_excerpt,
			'url'         => get_permalink( $term ),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context'       => 'https://schema.org',
			'@type'          => 'DefinedTermSet',
			'@id'            => doginvoice_glossary_url() . '#glossary',
			'name'           => 'Słowniczek KSeF',
			'description'    => 'Pojęcia związane z Krajowym Systemem e-Faktur wyjaśnione prostym językiem.',
			'url'            => doginvoice_glossary_url(),
			'inLanguage'     => 'pl-PL',
			'hasDefinedTerm' => $items,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>';
}

/**
 * Blok z zachętą do Doginvoice na końcu hasła i listy haseł.
 */
function doginvoice_glossary_cta() {
	?>
	<aside class="glossary-cta" aria-labelledby="glossary-cta-title" data-aos="fade-up">
		<h2 id="glossary-cta-title" class="glossary-cta-title typography--h3" data-remove-orphans>Faktury z KSeF bez logowania do portalu</h2>
		<p class="glossary-cta-text typography--body-lg" data-remove-orphans>
			Doginvoice sam pobiera faktury z KSeF, sprawdza w banku, które są opłacone, i przypomina klientom o zaległych płatnościach.
		</p>
		<div class="glossary-cta-buttons">
			<a class="btn" size="bg" color="green" href="https://app.doginvoice.com/register">
				<span class="btn-title">Załóż darmowe konto</span>
			</a>
			<a class="btn" size="bg" color="white" href="https://app.doginvoice.com/demo">
				<span class="btn-title">Zobacz demo</span>
			</a>
		</div>
	</aside>
	<?php
}
