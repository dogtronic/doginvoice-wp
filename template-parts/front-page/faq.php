<?php
/**
 * Front page section: FAQ
 *
 * Podstrony Cennik i Integracje pokazują tylko wybrane kategorie:
 * $args['categories'] to lista ich tytułów (np. „Integracje”). Bez tego
 * argumentu sekcja pokazuje wszystkie. Gdy żadna kategoria nie pasuje,
 * sekcja się nie wyświetla.
 *
 * Strona główna pomija kategorie przeniesione na podstrony:
 * $args['exclude'] to lista tytułów do pominięcia, a $args['more_links']
 * (etykieta => adres) to linki do tych podstron pod pytaniami.
 *
 * $args['featured'] = true pokazuje jedną krótką listę pytań z włączonym polem
 * „Pokaż na stronie głównej”, bez podziału na kategorie. Gdy żadne nie jest
 * zaznaczone, sekcja działa jak bez tego argumentu.
 *
 * @package doginvoice
 */

$faq_only = array_map( 'sanitize_title', (array) ( $args['categories'] ?? array() ) );
// Czy kategoria o tym tytule ma być pokazana.
$faq_skip  = array_map( 'sanitize_title', (array) ( $args['exclude'] ?? array() ) );
$faq_links = array_filter( (array) ( $args['more_links'] ?? array() ) );
$faq_shows = static function ( $title ) use ( $faq_only, $faq_skip ) {
	$slug = sanitize_title( $title );

	return ! in_array( $slug, $faq_skip, true ) && ( ! $faq_only || in_array( $slug, $faq_only, true ) );
};

$faq_featured = array();
if ( ! empty( $args['featured'] ) ) {
	foreach ( (array) get_field( 'faq_categories' ) as $faq_category ) {
		foreach ( (array) ( $faq_category['items'] ?? array() ) as $faq_item ) {
			if ( ! empty( $faq_item['on_front'] ) ) {
				$faq_featured[] = $faq_item;
			}
		}
	}
}

$faq_visible = $faq_featured ? 1 : 0;
foreach ( (array) get_field( 'faq_categories' ) as $faq_category ) {
	if ( ! $faq_featured && $faq_shows( $faq_category['title'] ?? '' ) ) {
		$faq_visible++;
	}
}

if ( ! $faq_visible ) {
	return;
}

$faq_shown = 0;
?>
    <?php
    $faq_badge = get_field( 'faq_badge' );
    $faq_title = get_field( 'faq_title' );
    ?>
    <!-- ===== FAQ ===== -->
    <section id="faq" class="faq" aria-labelledby="<?php echo esc_attr( $args['labelledby'] ?? 'faq-header-title' ); ?>">
      <?php if ( empty( $args['hide_header'] ) ) : ?>
      <header class="faq-header">
        <div class="faq-header-badge badge badge--white" data-aos="fade-up">
          <span class="badge-text"><?php echo esc_html( $faq_badge ); ?></span>
        </div>
        <h2
          id="faq-header-title"
          class="faq-header-title typography--h2"
          data-remove-orphans
          data-aos="fade-up">
          <?php echo esc_html( $faq_title ); ?>
        </h2>
      </header>
      <?php endif; ?>

      <?php if ( $faq_visible > 1 ) : ?>
      <nav class="faq-nav" aria-label="Kategorie FAQ" data-aos="fade-up">
        <ul class="faq-nav-list">
          <?php while ( have_rows( 'faq_categories' ) ) : the_row(); ?>
            <?php
            if ( ! $faq_shows( get_sub_field( 'title' ) ) ) {
              continue;
            }
            $faq_shown++;
            $category_slug = 'faq-' . sanitize_title( get_sub_field( 'title' ) );
            ?>
            <li>
              <button
                type="button"
                class="faq-nav-button<?php echo 1 === $faq_shown ? ' active' : ''; ?>"
                data-faq-target="<?php echo esc_attr( $category_slug ); ?>">
                <?php echo esc_html( get_sub_field( 'title' ) ); ?>
              </button>
            </li>
          <?php endwhile; ?>
        </ul>
      </nav>
      <?php endif; ?>

      <div class="faq-content">
        <?php $faq_shown = 0; ?>
        <?php if ( $faq_featured ) : ?>
          <div class="faq-category faq-category--featured" id="faq-najwazniejsze" data-aos="fade-up">
            <div class="borys-faq" aria-hidden="true">
              <span class="borys-faq-bubble">Pytaj śmiało.</span>
              <img
                class="borys-faq-image"
                src="<?php echo esc_url( doginvoice_asset_url( '/src/assets/images/borys/borys-przod.svg' ) ); ?>"
                alt=""
                width="87"
                height="114"
                loading="lazy" />
            </div>
            <div class="faq-category-panel" id="faq-najwazniejsze-panel">
              <div class="faq-items">
                <?php foreach ( $faq_featured as $faq_index => $faq_item ) : ?>
                  <div class="faq-item<?php echo 0 === $faq_index ? ' is-open' : ''; ?>">
                    <button
                      type="button"
                      class="faq-item-trigger"
                      aria-expanded="<?php echo 0 === $faq_index ? 'true' : 'false'; ?>">
                      <span class="faq-item-question"><?php echo esc_html( $faq_item['question'] ); ?></span>
                      <span class="faq-item-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-item-answer">
                      <?php foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $faq_item['answer'] ) ) ) as $paragraph ) : ?>
                        <p><?php echo esc_html( $paragraph ); ?></p>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>
        <?php while ( ! $faq_featured && have_rows( 'faq_categories' ) ) : the_row(); ?>
          <?php
          $category_title = get_sub_field( 'title' );
          if ( ! $faq_shows( $category_title ) ) {
            continue;
          }
          $faq_shown++;
          $category_slug  = 'faq-' . sanitize_title( $category_title );
          $is_first_category = 1 === $faq_shown;
          ?>
          <div class="faq-category" id="<?php echo esc_attr( $category_slug ); ?>" data-aos="fade-up">
            <h3 class="faq-category-title typography--h4"><?php echo esc_html( $category_title ); ?></h3>
            <?php if ( $is_first_category && is_front_page() ) : ?>
              <div class="borys-faq" aria-hidden="true">
                <span class="borys-faq-bubble">Pytaj śmiało.</span>
                <img
                  class="borys-faq-image"
                  src="<?php echo esc_url( doginvoice_asset_url( '/src/assets/images/borys/borys-przod.svg' ) ); ?>"
                  alt=""
                  width="87"
                  height="114"
                  loading="lazy" />
              </div>
            <?php endif; ?>
            <div class="faq-category-panel" id="<?php echo esc_attr( $category_slug ); ?>-panel">
              <div class="faq-items">
                <?php while ( have_rows( 'items' ) ) : the_row(); ?>
                  <?php
                  $is_open = $is_first_category && 1 === get_row_index();
                  $answer_paragraphs = array_filter( array_map( 'trim', explode( "\n", (string) get_sub_field( 'answer' ) ) ) );
                  ?>
                  <div class="faq-item<?php echo $is_open ? ' is-open' : ''; ?>">
                    <button
                      type="button"
                      class="faq-item-trigger"
                      aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
                      <span class="faq-item-question"><?php echo esc_html( get_sub_field( 'question' ) ); ?></span>
                      <span class="faq-item-icon" aria-hidden="true"></span>
                    </button>
                    <div class="faq-item-answer">
                      <?php foreach ( $answer_paragraphs as $paragraph ) : ?>
                        <p><?php echo esc_html( $paragraph ); ?></p>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php endwhile; ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>

      <?php if ( $faq_links ) : ?>
        <p class="faq-more typography--body-md" data-aos="fade-up">
          Więcej odpowiedzi:
          <?php foreach ( $faq_links as $faq_link_label => $faq_link_url ) : ?>
            <a class="faq-more-link" href="<?php echo esc_url( $faq_link_url ); ?>"><?php echo esc_html( $faq_link_label ); ?></a>
          <?php endforeach; ?>
        </p>
      <?php endif; ?>
    </section>

    <?php
    // Komplet pytań w danych strukturalnych ma podstrona FAQ; skrócona lista
    // opisuje tylko to, co widać.
    $faq_schema_questions = array();
    foreach ( $faq_featured as $faq_item ) {
      $faq_schema_questions[] = array(
        '@type'          => 'Question',
        'name'           => $faq_item['question'],
        'acceptedAnswer' => array(
          '@type' => 'Answer',
          'text'  => implode( ' ', array_filter( array_map( 'trim', explode( "\n", (string) $faq_item['answer'] ) ) ) ),
        ),
      );
    }
    while ( ! $faq_featured && have_rows( 'faq_categories' ) ) : the_row();
      if ( ! $faq_shows( get_sub_field( 'title' ) ) ) {
        continue;
      }
      while ( have_rows( 'items' ) ) : the_row();
        $schema_answer_paragraphs = array_filter( array_map( 'trim', explode( "\n", (string) get_sub_field( 'answer' ) ) ) );
        $faq_schema_questions[]   = array(
          '@type'          => 'Question',
          'name'           => get_sub_field( 'question' ),
          'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text'  => implode( ' ', $schema_answer_paragraphs ),
          ),
        );
      endwhile;
    endwhile;

    if ( ! empty( $faq_schema_questions ) ) :
      $faq_schema = array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $faq_schema_questions,
      );
      ?>
      <script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_UNICODE ); ?></script>
      <?php
    endif;
    ?>
