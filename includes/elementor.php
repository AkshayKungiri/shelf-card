<?php
/**
 * Elementor widget. Loaded only when Elementor is present.
 *
 * @package ShelfCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the widget after Elementor boots.
 *
 * @param \Elementor\Widgets_Manager $widgets Widgets manager.
 */
function shelf_card_register_elementor_widget( $widgets ) {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	require_once SHELF_CARD_DIR . 'includes/class-elementor-widget.php';
	$widgets->register( new Shelf_Card_Elementor_Widget() );
}
add_action( 'elementor/widgets/register', 'shelf_card_register_elementor_widget' );
