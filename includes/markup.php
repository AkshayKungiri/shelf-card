<?php
/**
 * Shared card markup for the block, ACF note, and Elementor widget.
 *
 * @package ShelfCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build the card HTML.
 *
 * @param array $args heading, summary, and product_id.
 * @return string
 */
function shelf_card_markup( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'heading'    => '',
			'summary'    => '',
			'product_id' => 0,
		)
	);

	$product_id = absint( $args['product_id'] );
	$heading    = (string) $args['heading'];
	$summary    = (string) $args['summary'];
	$image      = '';
	$price      = '';
	$stock      = '';
	$button     = '';
	$note       = '';

	if ( $product_id && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $product_id );
		if ( $product ) {
			if ( '' === $heading ) {
				$heading = $product->get_name();
			}
			if ( '' === $summary ) {
				$summary = $product->get_short_description();
			}

			$image_id = $product->get_image_id();
			if ( $image_id ) {
				$image = wp_get_attachment_image(
					$image_id,
					array( 96, 96 ),
					false,
					array(
						'class' => 'shelf-card__image',
					)
				);
			}

			$price = $product->get_price_html();
			$stock = $product->is_in_stock()
				? __( 'In stock', 'shelf-card' )
				: __( 'Out of stock', 'shelf-card' );

			if ( $product->is_purchasable() && $product->is_in_stock() ) {
				$button = sprintf(
					'<a class="shelf-card__button" href="%1$s">%2$s</a>',
					esc_url( $product->add_to_cart_url() ),
					esc_html__( 'Add to cart', 'shelf-card' )
				);
			}

			if ( function_exists( 'get_field' ) ) {
				$field = get_field( 'shelf_note', $product->get_id() );
				if ( is_string( $field ) ) {
					$note = $field;
				}
			}
		}
	}

	if ( '' === $heading && '' === $summary && '' === $image ) {
		return '';
	}

	$html  = '<article class="shelf-card">';
	$html .= $image ? '<div class="shelf-card__media">' . $image . '</div>' : '<div class="shelf-card__media" aria-hidden="true"></div>';
	$html .= '<div class="shelf-card__body">';
	if ( '' !== $heading ) {
		$html .= '<h3 class="shelf-card__title">' . esc_html( $heading ) . '</h3>';
	}
	if ( '' !== $summary ) {
		$html .= '<div class="shelf-card__summary">' . wp_kses_post( $summary ) . '</div>';
	}
	if ( '' !== $price ) {
		$html .= '<p class="shelf-card__price">' . wp_kses_post( $price ) . '</p>';
	}
	if ( '' !== $stock ) {
		$html .= '<p class="shelf-card__stock">' . esc_html( $stock ) . '</p>';
	}
	if ( '' !== $note ) {
		$html .= '<p class="shelf-card__note">' . esc_html( $note ) . '</p>';
	}
	$html .= $button;
	$html .= '</div></article>';

	return $html;
}
