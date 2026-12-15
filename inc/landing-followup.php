<?php
/**
 * Ręczna wysyłka maili do zapisanych na webinar: przypomnienie przed
 * startem i gotowe szablony HTML po webinarze.
 *
 * Na liście Landingi > Zapisy, po wybraniu jednego landingu w filtrze,
 * nad tabelą pojawia się box „Maile do zapisanych” z dwoma przyciskami:
 *
 * - „Wyślij test do mnie”: mail na adres zalogowanego użytkownika
 *   (temat z dopiskiem [TEST]), nic nie oznacza jako wysłane.
 * - „Wyślij do wszystkich”: mail do każdego zapisu z tego landingu, który
 *   go jeszcze nie dostał. Wysyłka idzie paczkami po kilkadziesiąt adresów
 *   (strona sama przechodzi do kolejnej paczki). Każdy zapis dostaje meta
 *   z datą wysyłki, więc ponowne kliknięcie dośle tylko brakujące maile.
 *
 * Przypomnienie („przypomnienie” na liście) to szablon
 * mailing/przypomnienie-webinar.html: termin i link do pokoju wstawiają się
 * z kokpitu landingu. Wysłane zapisuje się w meta _lp_signup_reminded
 * (kolumna „Przypomnienie wysłane” w CSV).
 *
 * Szablony to pliki mailing/webinar-*.html z motywu:
 * - temat maila to zawartość <title>,
 * - {{powitanie}} zamienia się na „Cześć, Imię!” (albo „Cześć!” bez imienia).
 *
 * Mail idzie przez wp_mail(), tak jak potwierdzenia i przypomnienia
 * z inc/landing-signup.php, do wszystkich zapisanych (także bez zgody
 * marketingowej), więc szablon ma zawierać to, co obiecaliśmy uczestnikom.
 *
 * @package doginvoice
 */

const DOGINVOICE_FOLLOWUP_BATCH = 25;

// Klucz przypomnienia na liście maili (szablony to nazwy plików .html).
const DOGINVOICE_FOLLOWUP_REMINDER = 'przypomnienie';

/**
 * Maile do wyboru: przypomnienie i szablony, klucz => temat.
 *
 * @return array<string,string>
 */
function doginvoice_followup_templates() {
	$templates = array( DOGINVOICE_FOLLOWUP_REMINDER => 'Przypomnienie przed webinarem (link do pokoju)' );
	foreach ( glob( get_template_directory() . '/mailing/webinar-*.html' ) ?: array() as $path ) {
		$file = basename( $path );
		$html = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$templates[ $file ] = doginvoice_followup_subject( $html );
	}
	return $templates;
}

/**
 * Temat maila z <title> szablonu.
 *
 * @param string $html Szablon.
 * @return string
 */
function doginvoice_followup_subject( $html ) {
	if ( ! preg_match( '#<title>(.*?)</title>#is', $html, $match ) ) {
		return '';
	}
	return trim( html_entity_decode( wp_strip_all_tags( $match[1] ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Czy mail nie jest gotowy do wysyłki: szablon ma niewypełniony znacznik,
 * np. {{TODO_LINK_NAGRANIA}}, a przypomnienie nie ma danych wydarzenia
 * albo linku do pokoju. Taki mail można wysłać tylko jako test.
 *
 * @param string $template   Klucz maila.
 * @param int    $landing_id Id landingu.
 * @return bool
 */
function doginvoice_followup_unfinished( $template, $landing_id = 0 ) {
	if ( DOGINVOICE_FOLLOWUP_REMINDER === $template ) {
		$event = doginvoice_landing_event( $landing_id );
		return ! $event || ! $event['join_url'];
	}
	$html = (string) file_get_contents( get_template_directory() . '/mailing/' . basename( $template ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return false !== strpos( $html, '{{TODO' );
}

/**
 * Klucz meta, w którym zapis pamięta wysyłkę danego szablonu.
 *
 * @param string $template Nazwa pliku szablonu.
 * @return string
 */
function doginvoice_followup_meta_key( $template ) {
	if ( DOGINVOICE_FOLLOWUP_REMINDER === $template ) {
		return '_lp_signup_reminded';
	}
	return '_lp_signup_mail_' . sanitize_key( basename( $template, '.html' ) );
}

/**
 * Wysyła mail na jeden adres.
 *
 * @param string $template   Klucz maila (zweryfikowany).
 * @param string $email      Adres odbiorcy.
 * @param string $name       Imię z formularza (może być puste).
 * @param bool   $test       Mail testowy: [TEST] w temacie.
 * @param int    $landing_id Id landingu (dane wydarzenia do przypomnienia).
 * @return bool
 */
function doginvoice_followup_send( $template, $email, $name, $test = false, $landing_id = 0 ) {
	// Samo imię: w polu bywa też nazwisko, a „Cześć, Jan Kowalski!” brzmi sztucznie.
	$first        = trim( (string) strtok( trim( (string) $name ), " \t" ) );
	$replacements = array( '{{powitanie}}' => $first ? 'Cześć, ' . esc_html( $first ) . '!' : 'Cześć!' );

	if ( DOGINVOICE_FOLLOWUP_REMINDER === $template ) {
		$event = doginvoice_landing_event( $landing_id );
		if ( ! $event || ! $event['join_url'] ) {
			return false;
		}
		$details = array_filter(
			array(
				$event['duration'] . ' min' . ( $event['format'] ? ' · ' . $event['format'] : '' ),
				$event['host_name'] ? 'Prowadzi: ' . $event['host_name'] . ( $event['host_role'] ? ', ' . $event['host_role'] : '' ) : '',
			)
		);
		$replacements += array(
			'{{godzina}}'     => esc_html( $event['time'] ),
			'{{tytul}}'       => esc_html( $event['title'] ),
			'{{termin}}'      => esc_html( $event['day'] . ' ' . $event['month'] . ' (' . $event['weekday'] . '), godz. ' . $event['time'] ),
			'{{szczegoly}}'   => implode( '<br/>', array_map( 'esc_html', $details ) ),
			'{{link_pokoju}}' => esc_url( $event['join_url'] ),
			'{{link_lp}}'     => esc_url( get_permalink( $landing_id ) ),
		);
		$file = 'przypomnienie-webinar.html';
	} else {
		$file = $template;
	}

	$html    = (string) file_get_contents( get_template_directory() . '/mailing/' . $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$html    = strtr( $html, $replacements );
	$subject = doginvoice_followup_subject( $html );

	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: hello@doginvoice.com' );

	return wp_mail( $email, ( $test ? '[TEST] ' : '' ) . $subject, $html, $headers );
}

/**
 * Liczba zapisów landingu: wszystkie i te, które dostały dany szablon.
 *
 * @param int    $landing_id Id landingu.
 * @param string $template   Nazwa pliku szablonu.
 * @return array{all:int,sent:int}
 */
function doginvoice_followup_counts( $landing_id, $template ) {
	$base = array(
		'post_type'   => 'lp_signup',
		'numberposts' => -1,
		'fields'      => 'ids',
		'post_status' => 'any',
	);
	$all  = get_posts( $base + array( 'meta_query' => array( array( 'key' => '_lp_signup_landing', 'value' => (int) $landing_id ) ) ) );
	$sent = get_posts(
		$base + array(
			'meta_query' => array(
				array( 'key' => '_lp_signup_landing', 'value' => (int) $landing_id ),
				array( 'key' => doginvoice_followup_meta_key( $template ), 'compare' => 'EXISTS' ),
			),
		)
	);
	return array(
		'all'  => count( $all ),
		'sent' => count( $sent ),
	);
}

/* -------------------------------------------------------------------------
 * Box nad listą zapisów
 * ---------------------------------------------------------------------- */

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-lp_signup' !== $screen->id || ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		// Wynik ostatniej wysyłki.
		// phpcs:disable WordPress.Security.NonceVerification
		if ( isset( $_GET['lp_followup'] ) ) {
			$result = sanitize_key( $_GET['lp_followup'] );
			if ( 'test' === $result ) {
				printf( '<div class="notice notice-success is-dismissible"><p>Mail testowy wysłany na %s.</p></div>', esc_html( wp_get_current_user()->user_email ) );
			} elseif ( 'test_failed' === $result ) {
				echo '<div class="notice notice-error is-dismissible"><p>Nie udało się wysłać maila testowego (wp_mail zwrócił błąd).</p></div>';
			} elseif ( 'done' === $result ) {
				$sent   = isset( $_GET['sent'] ) ? (int) $_GET['sent'] : 0;
				$failed = isset( $_GET['failed'] ) ? (int) $_GET['failed'] : 0;
				printf(
					'<div class="notice notice-%s is-dismissible"><p>Wysłano: <strong>%d</strong>.%s</p></div>',
					$failed ? 'warning' : 'success',
					(int) $sent,
					$failed ? ' Nie udało się: <strong>' . (int) $failed . '</strong> (kliknij „Wyślij do wszystkich” jeszcze raz, żeby ponowić tylko te).' : ''
				);
			} elseif ( 'unfinished' === $result ) {
				echo '<div class="notice notice-error is-dismissible"><p>Nie wysłano: mail nie jest gotowy. Szablon ma niewypełniony znacznik {{TODO…}} (np. brak linku do nagrania) albo landing nie ma linku do pokoju webinaru.</p></div>';
			} elseif ( 'busy' === $result ) {
				echo '<div class="notice notice-warning is-dismissible"><p>Wysyłka dla tego landingu już trwa w innym oknie. Spróbuj za minutę.</p></div>';
			}
		}

		$landing_id = isset( $_GET['lp_landing'] ) ? (int) $_GET['lp_landing'] : 0;
		// phpcs:enable WordPress.Security.NonceVerification

		$templates = doginvoice_followup_templates();

		echo '<div class="notice notice-info" style="padding:12px 16px"><h3 style="margin:0 0 8px">Maile do zapisanych</h3>';

		if ( ! $landing_id ) {
			echo '<p>Wybierz landing w filtrze nad listą i kliknij „Przefiltruj”, żeby wysłać mail do osób zapisanych na ten webinar.</p></div>';
			return;
		}

		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'doginvoice_followup_send' );
		echo '<input type="hidden" name="action" value="doginvoice_followup_send" />';
		echo '<input type="hidden" name="lp_landing" value="' . (int) $landing_id . '" />';
		echo '<p><strong>' . esc_html( get_the_title( $landing_id ) ) . '</strong></p>';
		echo '<p><select name="template" style="max-width:100%">';
		foreach ( $templates as $file => $subject ) {
			$counts = doginvoice_followup_counts( $landing_id, $file );
			printf(
				'<option value="%s">%s%s (%s): wysłano %d z %d</option>',
				esc_attr( $file ),
				doginvoice_followup_unfinished( $file, $landing_id ) ? '[NIEGOTOWY, tylko test] ' : '',
				esc_html( $subject ? $subject : '(brak <title>)' ),
				esc_html( DOGINVOICE_FOLLOWUP_REMINDER === $file ? 'z kokpitu landingu' : $file ),
				(int) $counts['sent'],
				(int) $counts['all']
			);
		}
		echo '</select></p>';
		echo '<p>';
		echo '<button type="submit" name="mode" value="test" class="button">Wyślij test do mnie (' . esc_html( wp_get_current_user()->user_email ) . ')</button> ';
		echo '<button type="submit" name="mode" value="all" class="button button-primary" onclick="return window.confirm(\'Wysłać ten mail do wszystkich zapisanych na ten landing, którzy go jeszcze nie dostali?\')">Wyślij do wszystkich</button>';
		echo '</p>';
		echo '<p class="description">Mail oznaczony [NIEGOTOWY] można wysłać tylko jako test: szablon ma niewypełniony znacznik {{TODO…}} (np. brak linku do nagrania) albo landing nie ma linku do pokoju.</p>';
		echo '<p class="description">Każdy zapis dostaje mail raz. Ponowne kliknięcie dośle tylko brakujące. Wysyłka idzie paczkami po ' . (int) DOGINVOICE_FOLLOWUP_BATCH . ', nie zamykaj karty do końca.</p>';
		echo '</form></div>';
	}
);

/* -------------------------------------------------------------------------
 * Wysyłka
 * ---------------------------------------------------------------------- */

/**
 * Obsługa przycisków. „all” wysyła jedną paczkę i, jeśli zostały adresy,
 * pokazuje stronę, która po sekundzie wywołuje kolejną paczkę (GET z tym
 * samym nonce). Liczniki i nieudane adresy biegu są w transiencie.
 */
function doginvoice_followup_handle() {
	check_admin_referer( 'doginvoice_followup_send' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( 'Brak uprawnień.' );
	}

	// phpcs:disable WordPress.Security.NonceVerification -- sprawdzone wyżej.
	$landing_id = isset( $_REQUEST['lp_landing'] ) ? (int) $_REQUEST['lp_landing'] : 0;
	$template   = isset( $_REQUEST['template'] ) ? basename( sanitize_text_field( wp_unslash( $_REQUEST['template'] ) ) ) : '';
	$mode       = isset( $_REQUEST['mode'] ) ? sanitize_key( $_REQUEST['mode'] ) : '';
	$run        = isset( $_REQUEST['run'] ) ? sanitize_key( $_REQUEST['run'] ) : '';
	// phpcs:enable WordPress.Security.NonceVerification

	if ( ! $landing_id || ! array_key_exists( $template, doginvoice_followup_templates() ) ) {
		wp_die( 'Nieznany landing albo szablon.' );
	}

	$back = add_query_arg(
		array(
			'post_type'  => 'lp_signup',
			'lp_landing' => $landing_id,
		),
		admin_url( 'edit.php' )
	);

	if ( 'test' === $mode ) {
		$user = wp_get_current_user();
		$ok   = doginvoice_followup_send( $template, $user->user_email, $user->first_name, true, $landing_id );
		wp_safe_redirect( add_query_arg( 'lp_followup', $ok ? 'test' : 'test_failed', $back ) );
		exit;
	}

	if ( 'all' !== $mode ) {
		wp_die( 'Nieznany tryb.' );
	}

	if ( doginvoice_followup_unfinished( $template, $landing_id ) ) {
		wp_safe_redirect( add_query_arg( 'lp_followup', 'unfinished', $back ) );
		exit;
	}

	// Blokada, żeby dwa okna nie wysyłały tego samego naraz.
	$lock = 'doginvoice_followup_lock_' . $landing_id;
	$new  = ! $run;
	if ( $new ) {
		if ( get_transient( $lock ) ) {
			wp_safe_redirect( add_query_arg( 'lp_followup', 'busy', $back ) );
			exit;
		}
		$run = strtolower( wp_generate_password( 10, false, false ) );
		set_transient( 'doginvoice_followup_run_' . $run, array( 'sent' => 0, 'failed' => array() ), DAY_IN_SECONDS );
	}
	$state = get_transient( 'doginvoice_followup_run_' . $run );
	if ( ! is_array( $state ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	set_transient( $lock, $run, 2 * MINUTE_IN_SECONDS );

	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
	}

	$meta_key = doginvoice_followup_meta_key( $template );
	$signups  = get_posts(
		array(
			'post_type'    => 'lp_signup',
			'post_status'  => 'any',
			'numberposts'  => DOGINVOICE_FOLLOWUP_BATCH,
			'orderby'      => 'ID',
			'order'        => 'ASC',
			'post__not_in' => $state['failed'] ? $state['failed'] : array( 0 ),
			'meta_query'   => array(
				array( 'key' => '_lp_signup_landing', 'value' => $landing_id ),
				array( 'key' => $meta_key, 'compare' => 'NOT EXISTS' ),
			),
		)
	);

	foreach ( $signups as $signup ) {
		$email = (string) get_post_meta( $signup->ID, '_lp_signup_email', true );
		$ok    = is_email( $email ) && doginvoice_followup_send(
			$template,
			$email,
			(string) get_post_meta( $signup->ID, '_lp_signup_name', true ),
			false,
			$landing_id
		);
		if ( $ok ) {
			update_post_meta( $signup->ID, $meta_key, current_time( 'mysql' ) );
			++$state['sent'];
		} else {
			$state['failed'][] = $signup->ID;
		}
	}
	set_transient( 'doginvoice_followup_run_' . $run, $state, DAY_IN_SECONDS );

	// Koniec: pełna paczka mogła być ostatnią, więc kończymy dopiero na niepełnej.
	if ( count( $signups ) < DOGINVOICE_FOLLOWUP_BATCH ) {
		delete_transient( $lock );
		delete_transient( 'doginvoice_followup_run_' . $run );
		wp_safe_redirect(
			add_query_arg(
				array(
					'lp_followup' => 'done',
					'sent'        => $state['sent'],
					'failed'      => count( $state['failed'] ),
				),
				$back
			)
		);
		exit;
	}

	$next   = add_query_arg(
		array(
			'action'     => 'doginvoice_followup_send',
			'lp_landing' => $landing_id,
			'template'   => $template,
			'mode'       => 'all',
			'run'        => $run,
			'_wpnonce'   => wp_create_nonce( 'doginvoice_followup_send' ),
		),
		admin_url( 'admin-post.php' )
	);
	$counts = doginvoice_followup_counts( $landing_id, $template );

	nocache_headers();
	echo '<!doctype html><html lang="pl"><head><meta charset="utf-8"><meta http-equiv="refresh" content="1;url=' . esc_url( $next ) . '"><title>Wysyłka…</title></head>';
	echo '<body style="font-family:-apple-system,BlinkMacSystemFont,sans-serif;padding:40px">';
	printf( '<h2>Wysyłam maile…</h2><p>Wysłano %d z %d. Nie zamykaj tej karty.</p>', (int) $counts['sent'], (int) $counts['all'] );
	echo '<p><a href="' . esc_url( $next ) . '">Dalej, jeśli strona się nie przeładuje</a></p></body></html>';
	exit;
}

add_action( 'admin_post_doginvoice_followup_send', 'doginvoice_followup_handle' );
