<?php
/**
 * Optional ACF note on products. The plugin still runs when ACF is absent.
 *
 * @package ShelfCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register a single public note field on products.
 */
function shelf_card_register_acf_field() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_shelf_card_note',
			'title'    => __( 'Shelf Card', 'shelf-card' ),
			'fields'   => array(
				array(
					'key'   => 'field_shelf_note',
					'label' => __( 'Shelf note', 'shelf-card' ),
					'name'  => 'shelf_note',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'product',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'shelf_card_register_acf_field' );
