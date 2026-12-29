<?php
/**
 * Zmiana rabatu rocznego od 1 stycznia 2027.
 *
 * Do końca 2026 plan roczny jest o 50% tańszy (75 i 150 zł). Od 2027 kosztuje
 * 99 i 199 zł miesięcznie, w komunikacji „4 miesiące gratis”, a do płatnych
 * planów rocznych dodajemy Doginvoice Box. Strona przełącza się sama o północy.
 *
 * Podgląd przed terminem: ?cennik=2027 (lokalnie albo po zalogowaniu do WP).
 *
 * @package doginvoice
 */

/**
 * Czy to podgląd nowego cennika przed terminem. Lokalną stronę poznajemy po
 * domenie, bo produkcja też zwraca wp_get_environment_type() = 'local'.
 *
 * @return bool
 */
function doginvoice_pricing_is_preview() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tylko podgląd, nic nie zapisuje.
	return isset( $_GET['cennik'] ) && '2027' === $_GET['cennik']
		&& ( '.local' === substr( (string) wp_parse_url( home_url(), PHP_URL_HOST ), -6 ) || current_user_can( 'edit_posts' ) );
}

/**
 * Czy obowiązuje cennik 2027.
 *
 * @return bool
 */
function doginvoice_pricing_2027() {
	static $start = null;
	if ( null === $start ) {
		$start = ( new DateTimeImmutable( '2027-01-01 00:00:00', new DateTimeZone( 'Europe/Warsaw' ) ) )->getTimestamp();
	}
	return time() >= $start || doginvoice_pricing_is_preview();
}

/**
 * Stare ceny roczne z pól strony głównej zamienia od 2027 na nowe. Każda inna
 * wartość wpisana w WP adminie przechodzi bez zmian, więc po wpisaniu tam
 * 99 i 199 ten filtr można usunąć.
 */
add_filter(
	'acf/format_value/key=field_doginvoice_pricing_plan_price_yearly',
	function ( $value ) {
		$new_prices = array(
			'75'  => '99',
			'150' => '199',
		);
		return doginvoice_pricing_2027() ? ( $new_prices[ (string) $value ] ?? $value ) : $value;
	},
	20
);

/**
 * Raz, przy pierwszym wejściu po północy 1 stycznia 2027, czyści WP Super Cache.
 * Bez tego zapisane kopie stron pokazywałyby stare ceny aż do wygaśnięcia.
 * Podglądu nie zapisujemy w cache, żeby nie trafił do zwykłych odwiedzających.
 */
function doginvoice_pricing_refresh_cache() {
	if ( doginvoice_pricing_is_preview() ) {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		return;
	}

	if ( ! doginvoice_pricing_2027() || get_option( 'doginvoice_pricing_2027_live' ) ) {
		return;
	}

	update_option( 'doginvoice_pricing_2027_live', 1 );
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
}
add_action( 'init', 'doginvoice_pricing_refresh_cache', 40 );
