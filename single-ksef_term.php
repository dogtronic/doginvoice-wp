<?php
/**
 * Słowniczek KSeF: strona jednego hasła. Układ jak we wpisie bloga
 * (klasy .blog-post z src/scss/_blog.scss, spis treści z nagłówków H2),
 * z definicją na górze, pytaniami, powiązanymi hasłami i źródłami.
 * Logika: inc/glossary.php, style dodatkowe: src/scss/_glossary.scss.
 *
 * @package doginvoice
 */

get_header();

while ( have_posts() ) :
	the_post();

	$term_id       = get_the_ID();
	$term_category = doginvoice_glossary_category( $term_id );
	$term_aka      = get_field( 'ksef_aka' );
	$term_legal    = get_field( 'ksef_legal' );
	$term_note     = get_field( 'ksef_note' );
	$term_faq      = array_filter(
		(array) get_field( 'ksef_faq' ),
		static function ( $row ) {
			return ! empty( $row['question'] ) && ! empty( $row['answer'] );
		}
	);
	$term_sources  = array_filter(
		(array) get_field( 'ksef_sources' ),
		static function ( $row ) {
			return ! empty( $row['url'] );
		}
	);
	$term_related  = array_filter(
		array_map( 'get_post', (array) get_field( 'ksef_related' ) ),
		static function ( $related ) {
			return $related && 'publish' === $related->post_status;
		}
	);

	// Sekcje z pól ACF dołączone do treści, żeby trafiły do spisu „Na tej stronie”.
	ob_start();
	?>
	<?php if ( $term_note ) : ?>
		<div class="glossary-term-note">
			<h2 id="w-doginvoice">W Doginvoice</h2>
			<p><?php echo esc_html( $term_note ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( $term_faq ) : ?>
		<h2 id="najczestsze-pytania">Najczęstsze pytania</h2>
		<div class="glossary-term-faq">
			<?php foreach ( $term_faq as $term_faq_row ) : ?>
				<details class="glossary-term-faq-item">
					<summary class="glossary-term-faq-question"><?php echo esc_html( $term_faq_row['question'] ); ?></summary>
					<p class="glossary-term-faq-answer"><?php echo esc_html( $term_faq_row['answer'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $term_sources ) : ?>
		<h2 id="zrodla">Źródła</h2>
		<ul class="glossary-term-sources">
			<?php foreach ( $term_sources as $term_source ) : ?>
				<li>
					<a href="<?php echo esc_url( $term_source['url'] ); ?>" target="_blank" rel="noopener">
						<?php echo esc_html( $term_source['label'] ? $term_source['label'] : $term_source['url'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php
	$term_document = doginvoice_content_with_toc( apply_filters( 'the_content', get_the_content() ) . ob_get_clean() );
	?>
	<main class="blog-post glossary-term">
		<?php doginvoice_breadcrumbs(); ?>

		<header class="blog-post-header" data-aos="fade-up">
			<?php if ( $term_category ) : ?>
				<div class="blog-post-header-badge badge badge--beige">
					<span class="badge-text"><?php echo esc_html( $term_category ); ?></span>
				</div>
			<?php endif; ?>
			<h1 class="blog-post-title typography--h2" data-remove-orphans><?php the_title(); ?></h1>
			<p class="blog-post-lead glossary-term-definition typography--body-lg" data-remove-orphans><?php echo esc_html( get_the_excerpt() ); ?></p>

			<dl class="glossary-term-meta typography--body-sm">
				<?php if ( $term_aka ) : ?>
					<div class="glossary-term-meta-row">
						<dt>Inaczej</dt>
						<dd><?php echo esc_html( $term_aka ); ?></dd>
					</div>
				<?php endif; ?>
				<?php if ( $term_legal ) : ?>
					<div class="glossary-term-meta-row">
						<dt>Podstawa prawna</dt>
						<dd><?php echo esc_html( $term_legal ); ?></dd>
					</div>
				<?php endif; ?>
				<div class="glossary-term-meta-row">
					<dt>Aktualizacja</dt>
					<dd><time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'j F Y' ) ); ?></time></dd>
				</div>
			</dl>
		</header>

		<div class="blog-post-layout<?php echo $term_document['toc'] ? ' blog-post-layout--with-toc' : ''; ?>">
			<?php if ( $term_document['toc'] ) : ?>
				<nav class="blog-toc" aria-label="Spis treści" data-aos="fade-up">
					<details class="blog-toc-panel" open>
						<summary class="blog-toc-label">Na tej stronie</summary>
						<?php echo doginvoice_render_toc( $term_document['toc'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</details>
				</nav>
			<?php endif; ?>

			<div class="glossary-term-body">
				<div class="blog-post-content" data-aos="fade-up">
					<?php echo $term_document['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<?php if ( $term_related ) : ?>
					<section class="glossary-related" aria-labelledby="glossary-related-title" data-aos="fade-up">
						<h2 id="glossary-related-title" class="glossary-related-title typography--h3">Powiązane pojęcia</h2>
						<ul class="glossary-related-list">
							<?php foreach ( $term_related as $term_related_post ) : ?>
								<li>
									<a class="glossary-item-link no-hover-effect" href="<?php echo esc_url( get_permalink( $term_related_post ) ); ?>">
										<h3 class="glossary-item-title typography--h4"><?php echo esc_html( $term_related_post->post_title ); ?></h3>
										<p class="glossary-item-text typography--body-md"><?php echo esc_html( wp_trim_words( $term_related_post->post_excerpt, 18, '…' ) ); ?></p>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
						<p class="glossary-related-all">
							<a class="glossary-related-all-link typography--body-md" href="<?php echo esc_url( doginvoice_glossary_url() ); ?>">Wszystkie pojęcia w słowniczku KSeF</a>
						</p>
					</section>
				<?php endif; ?>
			</div>
		</div>

		<?php doginvoice_glossary_cta(); ?>
		<?php doginvoice_glossary_term_schema( $term_id, $term_faq ); ?>
	</main>
	<?php
endwhile;

get_footer();
