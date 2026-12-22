<?php
/**
 * The template for displaying the front page
 *
 * front-page.php takes priority over home.php / index.php for the site
 * root, so this template renders the homepage's main content regardless
 * of the "Your homepage displays" setting in Settings > Reading. The
 * surrounding <head>/header and footer/scripts live in header.php and
 * footer.php so they can be shared with the other page templates.
 *
 * Each section below is its own file in template-parts/front-page/ so
 * sections can be edited independently; every part fetches its own ACF
 * fields via get_field().
 *
 * @package doginvoice
 */

get_header();
?>
  <main>
    <?php get_template_part( 'template-parts/front-page/hero' ); ?>
    <?php get_template_part( 'template-parts/front-page/trust' ); ?>
    <?php get_template_part( 'template-parts/front-page/commands' ); ?>
    <?php get_template_part( 'template-parts/front-page/offer' ); ?>
    <?php get_template_part( 'template-parts/front-page/features' ); ?>
    <?php // Sekcja „Płatności i wyciągi” zdjęta: to samo mówią Borys, oferta i karuzela funkcji. Odkomentuj, żeby wróciła. ?>
    <?php // get_template_part( 'template-parts/front-page/payments' ); ?>
    <?php // Tabela „Co robi księgowa, a co pokazuje Doginvoice” jest ukryta. Żeby wróciła, zmień accountant na true. ?>
    <?php get_template_part( 'template-parts/front-page/why-us', null, array( 'accountant' => false ) ); ?>
    <?php // Sekcja Doginvoice Box zdjęta ze strony głównej: Box ma pasek nad nagłówkiem, pozycję w menu i własną stronę. Odkomentuj, żeby wróciła. ?>
    <?php // get_template_part( 'template-parts/front-page/box' ); ?>
    <?php // Opinie i „Poznaj nas” przed cennikiem: najpierw zaufanie, potem cena. ?>
    <?php get_template_part( 'template-parts/front-page/testimonials' ); ?>
    <?php get_template_part( 'template-parts/front-page/founder' ); ?>
    <?php get_template_part( 'template-parts/front-page/pricing' ); ?>
    <?php get_template_part( 'template-parts/front-page/pricing-modal' ); ?>
    <?php get_template_part( 'template-parts/front-page/demo-modal' ); ?>
    <?php get_template_part( 'template-parts/front-page/promo-modal' ); ?>
    <?php get_template_part( 'template-parts/front-page/integrations' ); ?>
    <?php
    // Na stronie głównej są tylko pytania z włączonym polem „Pokaż na stronie
    // głównej”; komplet jest na podstronie FAQ. Bez tej podstrony albo bez
    // zaznaczonych pytań sekcja pokazuje kategorie jak wcześniej.
    $front_faq_url   = doginvoice_subpage_url( 'template-faq.php' );
    $front_faq_moved = array_filter(
      array(
        'Cennik i płatności' => doginvoice_subpage_url( 'template-pricing.php' ),
        'Integracje'         => doginvoice_subpage_url( 'template-integrations.php' ),
      )
    );
    get_template_part(
      'template-parts/front-page/faq',
      null,
      array(
        'featured'   => (bool) $front_faq_url,
        'exclude'    => array_keys( $front_faq_moved ),
        'more_links' => array_filter( array( 'Wszystkie pytania' => $front_faq_url ) ) + $front_faq_moved,
      )
    );
    ?>
    <?php get_template_part( 'template-parts/front-page/blog' ); ?>
  </main>

<?php get_footer(); ?>
