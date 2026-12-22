<?php
/**
 * Template Name: Cennik
 *
 * Osobna strona z cennikiem. Plany, opinie i odpowiedzi FAQ pochodzą z pól strony
 * głównej (te same pliki co w front-page.php), a nagłówek z pól ACF
 * „Nagłówek strony” tej strony. Style nagłówka w src/scss/_subpage.scss.
 * Sekcję „Załóż konto w 60 sekund” nad stopką dodaje footer.php.
 *
 * @package doginvoice
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main class="subpage" aria-labelledby="subpage-title">
		<?php doginvoice_subpage_hero(); ?>

		<?php
		doginvoice_landing_front_part(
			'pricing',
			array(
				'hide_header' => true,
				'labelledby'  => 'subpage-title',
			)
		);
		doginvoice_landing_front_part( 'pricing-modal' );
		// Opinie klientów z paskiem „Ponad 400 przedsiębiorców…”, jak na stronie głównej.
		doginvoice_landing_front_part( 'testimonials' );
		doginvoice_landing_front_part( 'faq', array( 'categories' => array( 'Cennik i płatności' ) ) );
		?>
	</main>
	<?php
endwhile;

get_footer();
