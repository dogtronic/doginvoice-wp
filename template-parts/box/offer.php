<?php

/**
 * Doginvoice Box: plakietka oferty (cena + dostawa)
 *
 * Używana w hero i w sekcji „Kup”. Cena i dostawa przychodzą z
 * doginvoice_box_offer() w inc/box.php — zmieniać tylko tam.
 *
 * @package doginvoice
 */

$offer = $args['offer'];
?>
<div class="box-offer" role="group" aria-label="Cena i dostawa">
  <div class="box-offer-cell">
    <span class="box-offer-cell-label">Cena</span>
    <strong class="box-offer-cell-value box-offer-cell-value--price"><?php echo esc_html( $offer['price'] ); ?> zł</strong>
  </div>
  <div class="box-offer-cell">
    <span class="box-offer-cell-label">Dostawa</span>
    <strong class="box-offer-cell-value"><?php echo esc_html( implode( '–', $offer['delivery_days'] ) ); ?> dni</strong>
    <span class="box-offer-cell-after"><?php echo $offer['shipping_cost'] ? esc_html( $offer['shipping_cost'] . ' zł' ) : 'robocze, gratis'; ?></span>
  </div>
</div>
