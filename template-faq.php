<?php
/**
 * Template Name: FAQ
 *
 * Komplet pytań z pól strony głównej (sekcja „FAQ”). Pytania o cennik
 * i integracje są na swoich podstronach, więc tutaj zostają do nich linki.
 *
 * @package doginvoice
 */

get_header();

$faq_page_moved = array_filter(
	array(
		'Cennik i płatności' => doginvoice_subpage_url( 'template-pricing.php' ),
		'Integracje'         => doginvoice_subpage_url( 'template-integrations.php' ),
	)
);

while ( have_posts() ) :
	the_post();
	?>
	<main class="subpage subpage--faq" aria-labelledby="subpage-title">
		<?php doginvoice_subpage_hero(); ?>

		<?php
		doginvoice_landing_front_part(
			'faq',
			array(
				'exclude'     => array_keys( $faq_page_moved ),
				'more_links'  => $faq_page_moved,
				'hide_header' => true,
				'labelledby'  => 'subpage-title',
			)
		);
		?>
	</main>
	<?php
endwhile;

get_footer();
