<?php
/**
 * Słowniczek KSeF: lista wszystkich haseł, alfabetycznie, z filtrem po
 * kategorii i wyszukiwarką (src/js/glossary.js). Hasła i ich definicje są
 * w zwykłym HTML, więc roboty widzą całą listę bez uruchamiania skryptów.
 * Logika: inc/glossary.php, style: src/scss/_glossary.scss.
 *
 * @package doginvoice
 */

get_header();

$glossary_terms   = doginvoice_glossary_terms();
$glossary_letters = array();
$glossary_cats    = array();

foreach ( $glossary_terms as $glossary_term ) {
	$glossary_letter                         = mb_strtoupper( mb_substr( $glossary_term->post_title, 0, 1 ) );
	$glossary_letters[ $glossary_letter ][]  = $glossary_term;
	$glossary_category                       = doginvoice_glossary_category( $glossary_term->ID );
	if ( $glossary_category ) {
		$glossary_cats[ $glossary_category ] = ( $glossary_cats[ $glossary_category ] ?? 0 ) + 1;
	}
}
?>
<main class="glossary" aria-labelledby="glossary-title">
	<?php doginvoice_breadcrumbs(); ?>

	<header class="glossary-header">
		<div class="badge badge--beige" data-aos="fade-up">
			<span class="badge-text"><?php echo esc_html( count( $glossary_terms ) ); ?> pojęć</span>
		</div>
		<h1 id="glossary-title" class="glossary-title typography--h2" data-remove-orphans data-aos="fade-up">Słowniczek KSeF</h1>
		<p class="glossary-lead typography--body-lg" data-remove-orphans data-aos="fade-up">
			Pojęcia związane z Krajowym Systemem e-Faktur wyjaśnione prostym językiem: krótka definicja, przykład z praktyki i odpowiedzi na najczęstsze pytania.
		</p>
	</header>

	<?php if ( $glossary_terms ) : ?>
		<div class="glossary-tools" data-glossary data-aos="fade-up">
			<label class="glossary-search">
				<span class="visually-hidden">Szukaj w słowniczku KSeF</span>
				<input class="glossary-search-input" type="search" placeholder="Szukaj pojęcia, np. token, UPO, offline" autocomplete="off" data-glossary-search />
			</label>

			<?php if ( count( $glossary_cats ) > 1 ) : ?>
				<ul class="glossary-filters" aria-label="Kategorie pojęć">
					<li>
						<button type="button" class="glossary-filter is-active" data-glossary-filter="" aria-pressed="true">Wszystkie</button>
					</li>
					<?php foreach ( $glossary_cats as $glossary_cat_name => $glossary_cat_count ) : ?>
						<li>
							<button type="button" class="glossary-filter" data-glossary-filter="<?php echo esc_attr( sanitize_title( $glossary_cat_name ) ); ?>" aria-pressed="false">
								<?php echo esc_html( $glossary_cat_name ); ?>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<nav class="glossary-letters" aria-label="Litery">
				<?php foreach ( array_keys( $glossary_letters ) as $glossary_letter ) : ?>
					<a class="glossary-letter no-hover-effect" href="#litera-<?php echo esc_attr( sanitize_title( $glossary_letter ) ); ?>" data-glossary-letter-link="<?php echo esc_attr( sanitize_title( $glossary_letter ) ); ?>"><?php echo esc_html( $glossary_letter ); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>

		<div class="glossary-list">
			<?php foreach ( $glossary_letters as $glossary_letter => $glossary_group ) : ?>
				<section class="glossary-group" id="litera-<?php echo esc_attr( sanitize_title( $glossary_letter ) ); ?>" data-glossary-group="<?php echo esc_attr( sanitize_title( $glossary_letter ) ); ?>">
					<h2 class="glossary-group-letter typography--h3"><?php echo esc_html( $glossary_letter ); ?></h2>
					<ul class="glossary-items">
						<?php foreach ( $glossary_group as $glossary_term ) : ?>
							<?php $glossary_category = doginvoice_glossary_category( $glossary_term->ID ); ?>
							<li class="glossary-item" data-glossary-item data-category="<?php echo esc_attr( sanitize_title( $glossary_category ) ); ?>" data-text="<?php echo esc_attr( mb_strtolower( $glossary_term->post_title . ' ' . get_field( 'ksef_aka', $glossary_term->ID ) ) ); ?>">
								<a class="glossary-item-link no-hover-effect" href="<?php echo esc_url( get_permalink( $glossary_term ) ); ?>">
									<h3 class="glossary-item-title typography--h4"><?php echo esc_html( $glossary_term->post_title ); ?></h3>
									<p class="glossary-item-text typography--body-md"><?php echo esc_html( $glossary_term->post_excerpt ); ?></p>
									<?php if ( $glossary_category ) : ?>
										<span class="glossary-item-category typography--body-sm"><?php echo esc_html( $glossary_category ); ?></span>
									<?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
			<p class="glossary-empty typography--body-lg" data-glossary-empty hidden>Nie mamy jeszcze takiego pojęcia. Spróbuj innego słowa albo wybierz kategorię „Wszystkie”.</p>
		</div>

		<?php doginvoice_glossary_set_schema( $glossary_terms ); ?>
	<?php else : ?>
		<p class="glossary-empty typography--body-lg">Słowniczek jest w przygotowaniu.</p>
	<?php endif; ?>

	<?php doginvoice_glossary_cta(); ?>
</main>
<?php
get_footer();
