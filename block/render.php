<?php
/**
 * Server render for the Shelf Card block.
 *
 * @package ShelfCard
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo shelf_card_markup(
	array(
		'product_id' => isset( $attributes['productId'] ) ? (int) $attributes['productId'] : 0,
		'heading'    => isset( $attributes['heading'] ) ? $attributes['heading'] : '',
		'summary'    => isset( $attributes['summary'] ) ? $attributes['summary'] : '',
	)
);
