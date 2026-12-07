<?php
/**
 * Elementor widget class.
 *
 * @package ShelfCard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Same card as the block, edited with Elementor controls.
 */
class Shelf_Card_Elementor_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'shelf-card';
	}

	/**
	 * Widget label.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Shelf Card', 'shelf-card' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-single-product';
	}

	/**
	 * Widget category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'content',
			array(
				'label' => __( 'Content', 'shelf-card' ),
			)
		);

		$this->add_control(
			'product_id',
			array(
				'label' => __( 'Product ID', 'shelf-card' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label' => __( 'Heading', 'shelf-card' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'summary',
			array(
				'label' => __( 'Summary', 'shelf-card' ),
				'type'  => \Elementor\Controls_Manager::TEXTAREA,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Front-end output. Elementor also prints the widget styles.
	 */
	public function get_style_depends() {
		return array( 'shelf-card-style' );
	}

	/**
	 * Render the card.
	 */
	protected function render() {
		wp_enqueue_style( 'shelf-card-style' );
		$settings = $this->get_settings_for_display();

		echo shelf_card_markup(
			array(
				'product_id' => isset( $settings['product_id'] ) ? (int) $settings['product_id'] : 0,
				'heading'    => isset( $settings['heading'] ) ? $settings['heading'] : '',
				'summary'    => isset( $settings['summary'] ) ? $settings['summary'] : '',
			)
		);
	}
}
