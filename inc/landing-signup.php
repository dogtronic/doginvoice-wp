<?php
/**
 * Zapisy na webinar z landingów (sekcja „Formularz zapisu”).
 *
 * Formularz to zwykły Contact Form 7 osadzony w sekcji landingu
 * (template-parts/landing/signup.php). Mail do zespołu wysyła sam CF7
 * (zakładka „Mail” formularza), a tutaj dzieje się reszta:
 *
 * 1. Każdy zapis trafia na listę Landingi > Zapisy (z eksportem CSV),
 *    razem z UTM-ami z adresu strony. Ten sam e-mail na tym samym
 *    landingu nadpisuje wcześniejszy zapis zamiast tworzyć duplikat.
 * 2. Uczestnik dostaje mail z linkiem do pokoju i plikiem .ics.
 * 3. Godzinę przed startem WP-Cron wysyła przypomnienie wszystkim
 *    zapisanym (każdemu raz).
 *
 * Dane wydarzenia (data, link do pokoju) są w zakładce „Góra strony”
 * landingu, funkcja doginvoice_landing_event() w inc/landing.php.
 * Zdarzenie Meta Webinar_Registration wysyła src/js/landing-signup.js.
 *
 * @package doginvoice
 */

const DOGINVOICE_SIGNUP_REMINDER_HOOK = 'doginvoice_landing_signup_reminder';

/* -------------------------------------------------------------------------
 * 1. Lista zapisów w kokpicie
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		register_post_type(
			'lp_signup',
			array(
				'labels'          => array(
					'name'          => 'Zapisy',
					'singular_name' => 'Zapis',
					'menu_name'     => 'Zapisy',
					'all_items'     => 'Zapisy z formularzy',
					'edit_item'     => 'Zapis',
					'search_items'  => 'Szukaj zapisów',
					'not_found'     => 'Brak zapisów',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'edit.php?post_type=landing',
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Pola zapisu: klucz meta => nagłówek kolumny (lista i CSV).
 *
 * @return array<string,string>
 */
function doginvoice_signup_columns() {
	return array(
		'_lp_signup_name'         => 'Imię',
		'_lp_signup_email'        => 'E-mail',
		'_lp_signup_company'      => 'Firma',
		'_lp_signup_marketing'    => 'Zgoda marketingowa',
		'_lp_signup_utm_source'   => 'utm_source',
		'_lp_signup_utm_medium'   => 'utm_medium',
		'_lp_signup_utm_campaign' => 'utm_campaign',
		'_lp_signup_utm_content'  => 'utm_content',
		'_lp_signup_reminded'     => 'Przypomnienie wysłane',
	);
}

add_filter(
	'manage_lp_signup_posts_columns',
	function () {
		return array(
			'cb'                 => '<input type="checkbox" />',
			'title'              => 'Zapis',
			'_lp_signup_company' => 'Firma',
			'_lp_signup_marketing' => 'Marketing',
			'lp_signup_landing'  => 'Landing',
			'lp_signup_source'   => 'Źródło',
			'date'               => 'Data',
		);
	}
);

add_action(
	'manage_lp_signup_posts_custom_column',
	function ( $column, $post_id ) {
		if ( '_lp_signup_company' === $column || '_lp_signup_marketing' === $column ) {
			echo esc_html( get_post_meta( $post_id, $column, true ) );
		} elseif ( 'lp_signup_landing' === $column ) {
			$landing_id = (int) get_post_meta( $post_id, '_lp_signup_landing', true );
			echo $landing_id ? esc_html( get_the_title( $landing_id ) ) : '';
		} elseif ( 'lp_signup_source' === $column ) {
			echo esc_html(
				implode(
					' / ',
					array_filter(
						array(
							get_post_meta( $post_id, '_lp_signup_utm_source', true ),
							get_post_meta( $post_id, '_lp_signup_utm_campaign', true ),
						)
					)
				)
			);
		}
	},
	10,
	2
);

// Filtr „wszystkie landingi / jeden landing” nad listą.
add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'lp_signup' !== $post_type ) {
			return;
		}
		$current = isset( $_GET['lp_landing'] ) ? (int) $_GET['lp_landing'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="lp_landing"><option value="0">Wszystkie landingi</option>';
		foreach ( get_posts( array( 'post_type' => 'landing', 'numberposts' => -1, 'post_status' => 'any' ) ) as $landing ) {
			printf( '<option value="%d"%s>%s</option>', (int) $landing->ID, selected( $current, $landing->ID, false ), esc_html( $landing->post_title ) );
		}
		echo '</select>';
	}
);

add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'lp_signup' !== $query->get( 'post_type' ) || empty( $_GET['lp_landing'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$query->set( 'meta_key', '_lp_signup_landing' );
		$query->set( 'meta_value', (int) $_GET['lp_landing'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
);

// Przycisk eksportu obok tytułu listy.
add_filter(
	'views_edit-lp_signup',
	function ( $views ) {
		$url = wp_nonce_url(
			add_query_arg(
				array(
					'action'     => 'doginvoice_signup_export',
					'lp_landing' => isset( $_GET['lp_landing'] ) ? (int) $_GET['lp_landing'] : 0, // phpcs:ignore WordPress.Security.NonceVerification
				),
				admin_url( 'admin-post.php' )
			),
			'doginvoice_signup_export'
		);
		$views['doginvoice_export'] = '<a href="' . esc_url( $url ) . '"><strong>Eksportuj CSV</strong></a>';
		return $views;
	}
);

add_action(
	'admin_post_doginvoice_signup_export',
	function () {
		check_admin_referer( 'doginvoice_signup_export' );
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( 'Brak uprawnień.' );
		}

		$landing_id = isset( $_GET['lp_landing'] ) ? (int) $_GET['lp_landing'] : 0;
		$args       = array(
			'post_type'   => 'lp_signup',
			'numberposts' => -1,
			'orderby'     => 'date',
			'order'       => 'ASC',
		);
		if ( $landing_id ) {
			$args['meta_key']   = '_lp_signup_landing';
			$args['meta_value'] = $landing_id;
		}

		$columns = doginvoice_signup_columns();

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=zapisy-' . gmdate( 'Y-m-d' ) . '.csv' );

		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // BOM, żeby Excel poprawnie czytał polskie znaki.
		fputcsv( $out, array_merge( array( 'Data', 'Landing' ), array_values( $columns ) ), ';' );
		foreach ( get_posts( $args ) as $signup ) {
			$row = array( get_the_date( 'Y-m-d H:i', $signup ), get_the_title( (int) get_post_meta( $signup->ID, '_lp_signup_landing', true ) ) );
			foreach ( array_keys( $columns ) as $key ) {
				$row[] = get_post_meta( $signup->ID, $key, true );
			}
			fputcsv( $out, $row, ';' );
		}
		fclose( $out );
		exit;
	}
);

// Podgląd pojedynczego zapisu: same dane, bez edycji.
add_action(
	'add_meta_boxes_lp_signup',
	function () {
		add_meta_box(
			'doginvoice_signup_data',
			'Dane zapisu',
			function ( $post ) {
				echo '<table class="widefat striped"><tbody>';
				$landing_id = (int) get_post_meta( $post->ID, '_lp_signup_landing', true );
				printf( '<tr><th>Landing</th><td>%s</td></tr>', esc_html( $landing_id ? get_the_title( $landing_id ) : '' ) );
				foreach ( doginvoice_signup_columns() + array( '_lp_signup_consent' => 'Zgoda', '_lp_signup_url' => 'Adres strony' ) as $key => $label ) {
					printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( get_post_meta( $post->ID, $key, true ) ) );
				}
				echo '</tbody></table>';
			},
			'lp_signup',
			'normal',
			'high'
		);
	}
);

/* -------------------------------------------------------------------------
 * 2. Zapis z formularza CF7 i mail do uczestnika
 * ---------------------------------------------------------------------- */

// CF7 przesyła id strony z formularzem (_wpcf7_container_post) tylko wewnątrz
// pętli WordPressa, a single-landing.php jej nie używa. Bez tego id nie
// wiadomo, z którego landingu jest zapis (puste też [_post_title] w mailu do
// zespołu). Filtr wpcf7_form_hidden_fields nie może nadpisać tego pola,
// więc wartość jest podmieniana w gotowym HTML formularza.
add_filter(
	'do_shortcode_tag',
	function ( $output, $tag ) {
		if ( 'contact-form-7' !== $tag || ! is_singular( 'landing' ) ) {
			return $output;
		}
		return preg_replace(
			'/(name="_wpcf7_container_post" value=")0(")/',
			'${1}' . (int) get_queried_object_id() . '${2}',
			$output,
			1
		);
	},
	10,
	2
);

/**
 * Landing, na którym wysłano formularz, o ile ma sekcję zapisu. Id strony
 * przychodzi z ukrytego pola CF7 (_wpcf7_container_post, por. filtr wyżej).
 *
 * @param WPCF7_Submission $submission Zgłoszenie.
 * @return int Id landingu albo 0.
 */
function doginvoice_signup_landing_id( $submission ) {
	$post_id = (int) $submission->get_meta( 'container_post_id' );

	if ( ! $post_id || 'landing' !== get_post_type( $post_id ) ) {
		return 0;
	}

	foreach ( (array) get_field( 'lp_sections', $post_id ) as $section ) {
		if ( 'signup' === ( $section['acf_fc_layout'] ?? '' ) ) {
			return $post_id;
		}
	}

	return 0;
}

add_action(
	'wpcf7_before_send_mail',
	function ( $contact_form, &$abort, $submission ) {
		$landing_id = doginvoice_signup_landing_id( $submission );
		if ( ! $landing_id ) {
			return;
		}

		$data  = $submission->get_posted_data();
		$email = sanitize_email( (string) ( $data['email'] ?? '' ) );
		if ( ! is_email( $email ) ) {
			return;
		}

		$name    = sanitize_text_field( (string) ( $data['imie'] ?? '' ) );
		$company = sanitize_text_field( (string) ( $data['firma'] ?? '' ) );
		// Zgoda marketingowa jest osobnym, nieobowiązkowym polem formularza.
		$marketing = empty( $data['zgoda-marketing'] ) ? 'nie' : 'tak';
		$url     = esc_url_raw( (string) $submission->get_meta( 'url' ) );

		// Ten sam e-mail na tym samym landingu: aktualizacja zamiast duplikatu.
		$existing = get_posts(
			array(
				'post_type'   => 'lp_signup',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_query'  => array(
					array( 'key' => '_lp_signup_landing', 'value' => $landing_id ),
					array( 'key' => '_lp_signup_email', 'value' => $email ),
				),
			)
		);

		$signup_id = $existing ? $existing[0] : wp_insert_post(
			array(
				'post_type'   => 'lp_signup',
				'post_status' => 'publish',
				'post_title'  => $name ? $name . ' – ' . $email : $email,
			)
		);
		if ( ! $signup_id || is_wp_error( $signup_id ) ) {
			return;
		}

		$meta = array(
			'_lp_signup_landing' => $landing_id,
			'_lp_signup_name'    => $name,
			'_lp_signup_email'   => $email,
			'_lp_signup_company' => $company,
			'_lp_signup_consent'   => current_time( 'mysql' ),
			'_lp_signup_marketing' => $marketing,
		);

		// Adres strony i UTM-y (kampania Meta dokleja je do linku) z pierwszego
		// zapisu: ponowny zapis bez UTM-ów nie kasuje źródła.
		if ( ! $existing ) {
			$meta['_lp_signup_url'] = $url;
			wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
			foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content' ) as $utm ) {
				$meta[ '_lp_signup_' . $utm ] = sanitize_text_field( (string) ( $query[ $utm ] ?? '' ) );
			}
		}

		foreach ( $meta as $key => $value ) {
			// Puste pole w ponownym zapisie (np. firma) nie kasuje wcześniejszej wartości.
			if ( $existing && '' === $value ) {
				continue;
			}
			update_post_meta( $signup_id, $key, $value );
		}

		if ( $existing ) {
			wp_update_post( array( 'ID' => $signup_id, 'post_title' => $name ? $name . ' – ' . $email : $email ) );
		}

		$event = doginvoice_landing_event( $landing_id );
		if ( ! $event ) {
			return;
		}

		$promo = 'tak' === $marketing ? doginvoice_signup_box_promo( $landing_id, 'email', 'potwierdzenie' ) : null;
		doginvoice_signup_send_mail( $email, $name, $event, 'confirmation', $promo );
		doginvoice_signup_schedule_reminder( $landing_id, $event );
	},
	10,
	3
);

/**
 * Zapowiedź Doginvoice Box dla zapisanych na webinar: karta w podziękowaniu
 * na landingu (template-parts/landing/signup.php) i P.S. w mailach. Tylko
 * w czasie przedsprzedaży (inc/box.php), potem znika sama.
 *
 * @param int    $landing_id Id landingu (nazwa kampanii w UTM).
 * @param string $medium     web | email.
 * @param string $content    Miejsce, np. podziekowanie, potwierdzenie.
 * @return array|null url, price, price_normal, until („27.12”).
 */
function doginvoice_signup_box_promo( $landing_id, $medium, $content ) {
	if ( ! function_exists( 'doginvoice_box_presale_active' ) || ! doginvoice_box_presale_active() ) {
		return null;
	}

	$offer = doginvoice_box_offer();

	return array(
		'url'          => add_query_arg(
			array(
				'utm_source'   => 'webinar',
				'utm_medium'   => $medium,
				'utm_campaign' => get_post_field( 'post_name', $landing_id ),
				'utm_content'  => $content,
			),
			doginvoice_box_page_url()
		),
		'price'        => $offer['price'],
		'price_normal' => $offer['price_normal'],
		'until'        => substr( $offer['presale_end'], 0, 5 ),
	);
}

/**
 * Wysyła mail z potwierdzeniem zapisu albo przypomnieniem.
 *
 * P.S. o Boxie to informacja handlowa, więc trafia tylko do osób
 * z zaznaczoną zgodą marketingową (wywołujący podaje $promo albo null).
 *
 * @param string     $email Adres uczestnika.
 * @param string     $name  Imię uczestnika.
 * @param array      $event Dane z doginvoice_landing_event().
 * @param string     $type  confirmation | reminder.
 * @param array|null $promo Dane z doginvoice_signup_box_promo().
 * @return bool
 */
function doginvoice_signup_send_mail( $email, $name, $event, $type, $promo = null ) {
	$when     = $event['day'] . ' ' . $event['month'] . ' (' . $event['weekday'] . '), godz. ' . $event['time'];
	$reminder = 'reminder' === $type;

	// Krótki temat: pełny tytuł webinaru jest w treści.
	$subject = $reminder
		? 'Za godzinę zaczynamy webinar (godz. ' . $event['time'] . ')'
		: 'Potwierdzenie zapisu na webinar: ' . $event['day'] . ' ' . $event['month'] . ', godz. ' . $event['time'];

	$lead = $reminder
		? 'za godzinę, o ' . $event['time'] . ', zaczynamy webinar. Link do pokoju jest poniżej. Wystarczy przeglądarka, nie trzeba niczego instalować.'
		: 'dziękujemy za zapis. Poniżej masz link do pokoju webinaru. Zapisz go albo dodaj wydarzenie do kalendarza. Godzinę przed startem przypomnimy Ci o nim mailem.';

	$button = $event['join_url']
		? '<tr><td style="padding:28px 0 8px"><a href="' . esc_url( $event['join_url'] ) . '" style="display:inline-block;padding:15px 28px;background-color:#4FD15F;color:#ffffff;font-weight:bold;text-decoration:none;font-size:16px">Dołącz do webinaru</a></td></tr>'
		. '<tr><td style="font-size:13px;color:#999999;word-break:break-all">' . esc_html( $event['join_url'] ) . '</td></tr>'
		: '';

	$calendar = $reminder ? '' : '<tr><td style="padding-top:20px;font-size:15px"><a href="' . esc_url( $event['calendar'] ) . '" style="color:#2b2b2b">Dodaj do Kalendarza Google</a> albo otwórz załącznik .ics, żeby dodać wydarzenie do Outlooka lub Apple Calendar.</td></tr>';

	$host = $event['host_name'] ? '<br />Prowadzi: ' . esc_html( $event['host_name'] . ( $event['host_role'] ? ', ' . $event['host_role'] : '' ) ) : '';

	$ps = $promo
		? '<tr><td style="padding-top:16px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:20px 28px;background-color:#ffffff;border-top:4px solid #4FD15F;font-size:15px">'
			. '<strong>P.S. Doginvoice Box w przedsprzedaży</strong><br />'
			. esc_html( 'Mały ekran na biurko, który na żywo pokazuje wpłaty, faktury z KSeF, terminy i wynik miesiąca z konta Doginvoice. Do ' . $promo['until'] . ' kosztuje ' . $promo['price'] . ' zł zamiast ' . $promo['price_normal'] . ' zł.' )
			. '<br /><a href="' . esc_url( $promo['url'] ) . '" style="color:#2b2b2b;font-weight:bold">Zobacz Doginvoice Box</a>'
			. '</td></tr></table></td></tr>'
		: '';

	$body = '<!doctype html><html lang="pl"><body style="margin:0;padding:0;background-color:#fffff5">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fffff5"><tr><td align="center" style="padding:32px 16px">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;font-family:Arial,\'Helvetica Neue\',Helvetica,sans-serif;color:#2b2b2b;font-size:16px;line-height:1.55">'
		. '<tr><td style="padding-bottom:24px;font-size:22px;font-weight:bold">Doginvoice</td></tr>'
		. '<tr><td style="padding:28px;background-color:#ffffff">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
		. '<tr><td style="font-size:22px;font-weight:bold;line-height:1.3;padding-bottom:16px">' . esc_html( $event['title'] ) . '</td></tr>'
		. '<tr><td>' . ( $name ? esc_html( $name ) . ', ' : 'Cześć, ' ) . esc_html( $lead ) . '</td></tr>'
		. '<tr><td style="padding-top:20px"><strong>' . esc_html( $when ) . '</strong><br />' . esc_html( $event['duration'] . ' min' . ( $event['format'] ? ' · ' . $event['format'] : '' ) ) . $host . '</td></tr>'
		. $button
		. $calendar
		. '</table></td></tr>'
		. $ps
		. '<tr><td style="padding-top:20px;font-size:13px;color:#999999">Dostajesz tę wiadomość, bo ten adres zapisano na webinar na doginvoice.com. Pytania? Odpisz na tego maila.</td></tr>'
		. '</table></td></tr></table></body></html>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: hello@doginvoice.com' );

	// Załącznik .ics w osobnym katalogu tymczasowym, żeby miał czytelną nazwę.
	$attachments = array();
	$ics_dir     = '';
	if ( ! $reminder ) {
		$ics_dir = trailingslashit( get_temp_dir() ) . 'lp-ics-' . wp_generate_password( 12, false, false );
		if ( wp_mkdir_p( $ics_dir ) && false !== file_put_contents( $ics_dir . '/webinar.ics', doginvoice_signup_ics( $event ) ) ) {
			$attachments[] = $ics_dir . '/webinar.ics';
		}
	}

	$sent = wp_mail( $email, $subject, $body, $headers, $attachments );

	foreach ( $attachments as $file ) {
		wp_delete_file( $file );
	}
	if ( $ics_dir && is_dir( $ics_dir ) ) {
		rmdir( $ics_dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	}

	return $sent;
}

/**
 * Plik kalendarza (.ics) z wydarzeniem.
 *
 * @param array $event Dane z doginvoice_landing_event().
 * @return string
 */
function doginvoice_signup_ics( $event ) {
	$utc    = new DateTimeZone( 'UTC' );
	$escape = static function ( $text ) {
		return str_replace( array( '\\', ';', ',', "\n" ), array( '\\\\', '\;', '\,', '\n' ), $text );
	};

	$lines = array(
		'BEGIN:VCALENDAR',
		'VERSION:2.0',
		'PRODID:-//Doginvoice//Webinar//PL',
		'METHOD:PUBLISH',
		'BEGIN:VEVENT',
		'UID:webinar-' . $event['id'] . '@doginvoice.com',
		'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ),
		'DTSTART:' . $event['start']->setTimezone( $utc )->format( 'Ymd\THis\Z' ),
		'DTEND:' . $event['end']->setTimezone( $utc )->format( 'Ymd\THis\Z' ),
		'SUMMARY:' . $escape( $event['title'] ),
		'DESCRIPTION:' . $escape( 'Link do webinaru: ' . $event['join_url'] ),
		'LOCATION:' . $escape( $event['join_url'] ),
		'URL:' . $event['join_url'],
		'BEGIN:VALARM',
		'TRIGGER:-PT30M',
		'ACTION:DISPLAY',
		'DESCRIPTION:' . $escape( $event['title'] ),
		'END:VALARM',
		'END:VEVENT',
		'END:VCALENDAR',
	);

	// RFC 5545: linie dłuższe niż 75 bajtów są łamane, a kontynuacja zaczyna
	// się od spacji. Łamanie po całych znakach, żeby nie przeciąć litery UTF-8.
	$folded = array();
	foreach ( $lines as $line ) {
		$chunk = '';
		foreach ( preg_split( '//u', $line, -1, PREG_SPLIT_NO_EMPTY ) as $char ) {
			if ( strlen( $chunk . $char ) > 75 ) {
				$folded[] = $chunk;
				$chunk    = ' ';
			}
			$chunk .= $char;
		}
		$folded[] = $chunk;
	}

	return implode( "\r\n", $folded ) . "\r\n";
}

/* -------------------------------------------------------------------------
 * 3. Przypomnienie godzinę przed startem
 * ---------------------------------------------------------------------- */

/**
 * Planuje przypomnienie dla landingu (raz na landing i termin; zmiana
 * terminu w kokpicie planuje nowe, stare nic nie wyśle, bo sprawdza datę).
 *
 * @param int   $landing_id Id landingu.
 * @param array $event      Dane z doginvoice_landing_event().
 */
function doginvoice_signup_schedule_reminder( $landing_id, $event ) {
	$time = $event['start']->getTimestamp() - HOUR_IN_SECONDS;
	$args = array( (int) $landing_id, $event['start']->getTimestamp() );

	if ( $time > time() && ! wp_next_scheduled( DOGINVOICE_SIGNUP_REMINDER_HOOK, $args ) ) {
		wp_schedule_single_event( $time, DOGINVOICE_SIGNUP_REMINDER_HOOK, $args );
	}
}

add_action(
	DOGINVOICE_SIGNUP_REMINDER_HOOK,
	function ( $landing_id, $start ) {
		$event = doginvoice_landing_event( $landing_id );

		// Termin zmieniony albo karta webinaru wyłączona: to przypomnienie jest nieaktualne.
		if ( ! $event || $event['start']->getTimestamp() !== (int) $start || time() > $event['end']->getTimestamp() ) {
			return;
		}

		$signups = get_posts(
			array(
				'post_type'   => 'lp_signup',
				'numberposts' => -1,
				'meta_query'  => array(
					array( 'key' => '_lp_signup_landing', 'value' => (int) $landing_id ),
					array( 'key' => '_lp_signup_reminded', 'compare' => 'NOT EXISTS' ),
				),
			)
		);

		$promo = doginvoice_signup_box_promo( $landing_id, 'email', 'przypomnienie' );

		foreach ( $signups as $signup ) {
			$sent = doginvoice_signup_send_mail(
				get_post_meta( $signup->ID, '_lp_signup_email', true ),
				get_post_meta( $signup->ID, '_lp_signup_name', true ),
				$event,
				'reminder',
				'tak' === get_post_meta( $signup->ID, '_lp_signup_marketing', true ) ? $promo : null
			);
			if ( $sent ) {
				update_post_meta( $signup->ID, '_lp_signup_reminded', current_time( 'mysql' ) );
			}
		}
	},
	10,
	2
);
