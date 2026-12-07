<?php
/**
 * Plugin Name: Shelf Card
 * Description: A server-rendered product card. WooCommerce supplies the price and stock when it is active. The stylesheet loads only on pages that contain the block.
 * Version: 1.0.0
 * Requires at least: 6.7
 * Requires PHP: 7.4
 * Author: Akshay Kungiri
 * Author URI: https://akshaykungiri.me
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: shelf-card
 *
 * @package ShelfCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHELF_CARD_FILE', __FILE__ );
define( 'SHELF_CARD_DIR', plugin_dir_path( __FILE__ ) );

require_once SHELF_CARD_DIR . 'includes/markup.php';
require_once SHELF_CARD_DIR . 'includes/acf.php';
require_once SHELF_CARD_DIR . 'includes/elementor.php';

/**
 * Register the block and the editor product search route.
 */
function shelf_card_init() {
	wp_register_style(
		'shelf-card-style',
		plugins_url( 'block/style.css', SHELF_CARD_FILE ),
		array(),
		'1.0.0'
	);

	register_block_type( SHELF_CARD_DIR . 'block' );

	register_rest_route(
		'shelf-card/v1',
		'/products',
		array(
			'methods'             => 'GET',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'callback'            => 'shelf_card_rest_products',
		)
	);
}
add_action( 'init', 'shelf_card_init' );

/**
 * Recent published products for the block editor select.
 *
 * @return WP_REST_Response
 */
function shelf_card_rest_products() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return rest_ensure_response( array() );
	}

	$products = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => 20,
			'orderby' => 'date',
			'order'  => 'DESC',
		)
	);

	$rows = array();
	foreach ( $products as $product ) {
		$rows[] = array(
			'id'   => $product->get_id(),
			'name' => $product->get_name(),
		);
	}

	return rest_ensure_response( $rows );
}
