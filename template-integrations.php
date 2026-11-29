<?php
/**
 * Template Name: Integracje
 *
 * Osobna strona z integracjami. Opisy integracji są w
 * doginvoice_integration_groups() (inc/subpages.php), grafika z logotypami
 * i odpowiedzi FAQ pochodzą z pól strony głównej, a nagłówek z pól ACF
 * „Nagłówek strony” tej strony. Kafelki mają wygląd sekcji „Dlaczego
 * Doginvoice?” (src/scss/_why-us.scss), nagłówek: src/scss/_subpage.scss.
 *
 * @package doginvoice
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main class="subpage" aria-labelledby="subpage-title">
		<?php doginvoice_subpage_hero(); ?>

		<?php foreach ( doginvoice_integration_groups() as $group_index => $group ) : ?>
			<?php
			$group_id    = 'integracje-grupa-' . ( $group_index + 1 );
			$group_count = count( $group['items'] );
			?>
			<section class="lp-section max-width" aria-labelledby="<?php echo esc_attr( $group_id ); ?>">
				<header class="lp-head">
					<h2 id="<?php echo esc_attr( $group_id ); ?>" class="lp-head-title typography--h3" data-remove-orphans data-aos="fade-up">
						<?php echo esc_html( $group['title'] ); ?>
					</h2>
					<p class="lp-head-description typography--body-lg" data-remove-orphans data-aos="fade-up">
						<?php echo esc_html( $group['description'] ); ?>
					</p>
				</header>

				<ul class="why-us-grid<?php echo 2 === $group_count || 4 === $group_count ? ' lp-grid--two' : ''; ?>">
					<?php foreach ( $group['items'] as $item_index => $item ) : ?>
						<li class="why-us-grid-item" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( ( $item_index % 3 ) * 100 ); ?>">
							<?php doginvoice_integration_card_media( $item ); ?>
							<h3 class="why-us-grid-item-title typography--h4"><?php echo esc_html( $item['title'] ); ?></h3>
							<p class="why-us-grid-item-description typography--body-md" data-remove-orphans>
								<?php echo esc_html( $item['description'] ); ?>
							</p>
							<?php if ( ! empty( $item['link_url'] ) ) : ?>
								<a class="subpage-card-link typography--body-md" href="<?php echo esc_url( $item['link_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $item['link_label'] ); ?>
								</a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php
			if ( ! empty( $group['after'] ) ) {
				doginvoice_landing_front_part( $group['after'] );
			}
			?>
		<?php endforeach; ?>

		<?php
		doginvoice_landing_front_part( 'integrations' );
		doginvoice_landing_front_part( 'faq', array( 'categories' => array( 'Integracje' ) ) );
		?>
	</main>
	<?php
endwhile;

get_footer();
