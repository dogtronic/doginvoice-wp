<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package doginvoice
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function doginvoice_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	// Ta sama stopka co na stronach tekstowych: bez ciemnego tła,
	// panel leży na beżu strony.
	// Wyjątek: landing DogInvoice Box ma sekcję CTA nad stopką, więc dostaje
	// ciemną stopkę jak strona główna.
	if ( is_404() ) {
		$classes[] = 'page-404';
	} elseif ( is_page_template( 'page-doginvoice-box.php' ) ) {
		$classes[] = 'page-box';
	} elseif ( is_page_template( array( 'template-pricing.php', 'template-integrations.php', 'template-faq.php' ) ) ) {
		// Podstrony Cennik, Integracje i FAQ kończą się sekcją FAQ jak strona główna,
		// więc mają jej ciemną stopkę.
		$classes[] = 'page-subpage';
	} elseif ( ( is_page() && ! is_front_page() ) || is_singular( array( 'post', 'ksef_term' ) ) || is_post_type_archive( 'ksef_term' ) ) {
		$classes[] = 'page-text';
	}

	// Pasek przedsprzedaży Boxa nad nagłówkiem (header.php, _header.scss).
	if ( doginvoice_box_bar_visible() ) {
		$classes[] = 'has-box-bar';
	}

	return $classes;
}
add_filter( 'body_class', 'doginvoice_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function doginvoice_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'doginvoice_pingback_header' );

/**
 * Allow SVG uploads (needed for the "Dlaczego DogInvoice?" icon fields).
 *
 * WordPress blocks SVG uploads by default since a malicious SVG can carry
 * embedded scripts. Restricting this to manage_options keeps that risk
 * limited to trusted admins instead of opening it to every uploader role.
 */
function doginvoice_allow_svg_upload( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'doginvoice_allow_svg_upload' );

/**
 * SVGs have no raster dimensions, so the media library grid/list views
 * render them as a tiny broken-looking icon without this.
 */
function doginvoice_fix_svg_media_preview() {
	?>
	<style>
		.media-icon img[src$=".svg"],
		.attachment-preview img[src$=".svg"],
		.thumbnail img[src$=".svg"] {
			width: 100% !important;
			height: auto !important;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'doginvoice_fix_svg_media_preview' );

/**
 * Honeypot spam check for the Contact Form 7 partner-program form.
 *
 * CF7 has no built-in honeypot, so the "firma-druga" field (hidden off-screen
 * via .partner-form-hp in _partner-form.scss) is treated as a trap: real
 * visitors never see or fill it, so any submission with it filled is spam.
 *
 * @param bool               $spam    Current spam status.
 * @param WPCF7_Submission   $submission Submission object.
 * @return bool
 */
function doginvoice_cf7_honeypot_spam_check( $spam, $submission ) {
	if ( $spam ) {
		return $spam;
	}

	$data = $submission->get_posted_data();

	if ( ! empty( $data['firma-druga'] ) ) {
		return true;
	}

	return $spam;
}
add_filter( 'wpcf7_spam', 'doginvoice_cf7_honeypot_spam_check', 10, 2 );

/**
 * Adres pliku motywu z wersją z daty modyfikacji (?ver=…).
 *
 * Skrypty w footer.php są wstawiane ręcznie, bez wp_enqueue_script, więc
 * bez tego parametru przeglądarka i Cloudflare trzymają starą wersję pliku
 * przez kilka godzin po wdrożeniu.
 *
 * @param string $path Ścieżka względem katalogu motywu, np. '/src/js/box.js'.
 * @return string
 */
function doginvoice_asset_url( $path ) {
	$file = get_template_directory() . $path;
	$url  = get_template_directory_uri() . $path;

	return file_exists( $file ) ? add_query_arg( 'ver', (string) filemtime( $file ), $url ) : $url;
}

/**
 * Atrybuty width i height dla obrazka z pola ACF (tablica), żeby przeglądarka
 * zarezerwowała miejsce przed pobraniem pliku. Pusty tekst, gdy WordPress nie
 * zna wymiarów (np. część plików SVG).
 *
 * @param array|mixed $image Obrazek z ACF (format „tablica”).
 * @param string      $size  Rozmiar WordPressa, którego wymiary podać (domyślnie oryginał).
 * @return string Atrybuty ze spacją na początku albo pusty tekst.
 */
function doginvoice_image_dimensions( $image, $size = '' ) {
	if ( ! is_array( $image ) ) {
		return '';
	}

	$width  = (int) ( $size ? ( $image['sizes'][ $size . '-width' ] ?? 0 ) : ( $image['width'] ?? 0 ) );
	$height = (int) ( $size ? ( $image['sizes'][ $size . '-height' ] ?? 0 ) : ( $image['height'] ?? 0 ) );

	if ( $width < 2 || $height < 2 ) {
		return '';
	}

	return sprintf( ' width="%d" height="%d"', $width, $height );
}

/**
 * Przekierowuje doginvoice.com/register do rejestracji w aplikacji.
 *
 * Starsze reklamy prowadzą na ten adres. Parametry (UTM, fbclid) przechodzą
 * dalej, żeby rejestracja była przypisana do reklamy.
 */
function doginvoice_redirect_register() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$request = wp_unslash( $_SERVER['REQUEST_URI'] );
	$path    = (string) wp_parse_url( $request, PHP_URL_PATH );

	if ( '/register' !== untrailingslashit( $path ) ) {
		return;
	}

	$query = (string) wp_parse_url( $request, PHP_URL_QUERY );

	wp_redirect( 'https://app.doginvoice.com/register' . ( '' !== $query ? '?' . $query : '' ), 302, 'Doginvoice' );
	exit;
}
add_action( 'template_redirect', 'doginvoice_redirect_register', 1 );
