<?php
/**
 * Elementor Accommodation Slider Widget.
 *
 * Unique, modern, user-friendly room carousel with serialized controls,
 * three distinct card designs (Classic Modern, Minimal Editorial, Luxury Overlay),
 * flexible navigation arrow layouts, and animated pagination styles.
 *
 * @package Zamzam Hotel Booking
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Zamhb_Room_Slider_Widget
 */
class Zamhb_Room_Slider_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zamhb-accomodation-slider';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Accommodation Slider', 'zamzam-hotel-booking' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-media-carousel';
	}

	/**
	 * Widget category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return [ 'zamhb_category' ];
	}

	/**
	 * Style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return [ 'zamhb-widget-styles', 'zamhb-widgets-style' ];
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return [ 'hotel', 'room', 'accommodation', 'slider', 'carousel', 'booking', 'zamzam' ];
	}

	/**
	 * Fetch accommodation category options safely.
	 *
	 * @return array
	 */
	protected function get_category_options() {
		$terms = get_terms(
			[
				'taxonomy'   => 'zamhb_category',
				'hide_empty' => false,
			]
		);

		$options = [];
		if ( ! is_wp_error( $terms ) && is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->slug ] = $term->name;
			}
		}

		return $options;
	}

	/**
	 * Register widget controls — serialized part by part.
	 */
	protected function register_controls() {
		// Content Tab.
		$this->register_content_layout_controls();
		$this->register_content_query_controls();
		$this->register_content_slider_controls();
		$this->register_content_nav_controls();
		$this->register_content_media_controls();
		$this->register_content_body_controls();
		$this->register_content_pricing_button_controls();

		// Style Tab.
		$this->register_style_card_controls();
		$this->register_style_media_badge_controls();
		$this->register_style_title_excerpt_controls();
		$this->register_style_pills_features_controls();
		$this->register_style_pricing_controls();
		$this->register_style_button_controls();
		$this->register_style_arrows_controls();
		$this->register_style_dots_controls();
	}

	/* =====================================================================
	 * CONTENT TAB
	 * ===================================================================== */

	/**
	 * 01. Layout & Card Style
	 */
	protected function register_content_layout_controls() {
		$this->start_controls_section(
			'section_layout',
			[
				'label' => esc_html__( '01. Layout & Card Style', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'zamhb_slider_style',
			[
				'label'       => esc_html__( 'Card Design', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'style1',
				'label_block' => true,
				'options'     => [
					'style1' => esc_html__( 'Style 1 — Classic Modern', 'zamzam-hotel-booking' ),
					'style2' => esc_html__( 'Style 2 — Minimal Editorial', 'zamzam-hotel-booking' ),
					'style3' => esc_html__( 'Style 3 — Luxury Overlay', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_responsive_control(
			'card_min_height',
			[
				'label'      => esc_html__( 'Overlay Card Height', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 280, 'max' => 680 ],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 420,
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern.zamhb-slider-style-style3 .zamhb-s-card' => 'min-height: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'zamhb_slider_style' => 'style3',
				],
			]
		);

		$this->add_control(
			'equal_height',
			[
				'label'        => esc_html__( 'Equal Height Slides', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Query Settings
	 */
	protected function register_content_query_controls() {
		$this->start_controls_section(
			'section_query',
			[
				'label' => esc_html__( '02. Query Settings', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'category',
			[
				'label'       => esc_html__( 'Categories', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->get_category_options(),
				'default'     => [],
				'multiple'    => true,
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to include all room categories.', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_control(
			'per_page',
			[
				'label'       => esc_html__( 'Total Rooms', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 8,
				'min'         => -1,
				'max'         => 100,
				'description' => esc_html__( 'Set -1 to show all published accommodations.', 'zamzam-hotel-booking' ),
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'room_orderby',
			[
				'label'   => esc_html__( 'Order By', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => [
					'date'       => esc_html__( 'Date', 'zamzam-hotel-booking' ),
					'title'      => esc_html__( 'Title', 'zamzam-hotel-booking' ),
					'menu_order' => esc_html__( 'Menu Order', 'zamzam-hotel-booking' ),
					'ID'         => esc_html__( 'ID', 'zamzam-hotel-booking' ),
					'name'       => esc_html__( 'Slug', 'zamzam-hotel-booking' ),
					'rand'       => esc_html__( 'Random', 'zamzam-hotel-booking' ),
					'none'       => esc_html__( 'None', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'room_order',
			[
				'label'   => esc_html__( 'Order', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => [
					'DESC' => esc_html__( 'Descending (DESC)', 'zamzam-hotel-booking' ),
					'ASC'  => esc_html__( 'Ascending (ASC)', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'room_offset',
			[
				'label'   => esc_html__( 'Offset', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
				'min'     => 0,
				'max'     => 100,
			]
		);

		$this->add_control(
			'empty_text',
			[
				'label'       => esc_html__( 'Empty State Text', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'No accommodations found.', 'zamzam-hotel-booking' ),
				'label_block' => true,
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 03. Slider Settings
	 */
	protected function register_content_slider_controls() {
		$this->start_controls_section(
			'section_slider',
			[
				'label' => esc_html__( '03. Slider Settings', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading_responsive_cols',
			[
				'label' => esc_html__( 'Slides Per View', 'zamzam-hotel-booking' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$col_options = [
			'1'   => '1',
			'1.5' => '1.5',
			'2'   => '2',
			'2.5' => '2.5',
			'3'   => '3',
			'3.5' => '3.5',
			'4'   => '4',
			'5'   => '5',
		];

		$this->add_control(
			'col_xl',
			[
				'label'   => esc_html__( 'Wide Desktop (≥ 1400px)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => $col_options,
			]
		);

		$this->add_control(
			'col_lg',
			[
				'label'   => esc_html__( 'Desktop (≥ 1200px)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => $col_options,
			]
		);

		$this->add_control(
			'col_md',
			[
				'label'   => esc_html__( 'Laptop (≥ 992px)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '2',
				'options' => $col_options,
			]
		);

		$this->add_control(
			'col_sm',
			[
				'label'   => esc_html__( 'Tablet (≥ 768px)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '2',
				'options' => $col_options,
			]
		);

		$this->add_control(
			'col_xs',
			[
				'label'   => esc_html__( 'Mobile (< 768px)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '1',
				'options' => $col_options,
			]
		);

		$this->add_control(
			'heading_behavior',
			[
				'label'     => esc_html__( 'Behavior & Motion', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'item_gap',
			[
				'label'   => esc_html__( 'Space Between Slides (px)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 24,
				'min'     => 0,
				'max'     => 80,
			]
		);

		$this->add_control(
			'slides_per_group',
			[
				'label'   => esc_html__( 'Slides To Scroll', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => esc_html__( '1 Slide', 'zamzam-hotel-booking' ),
					'2' => esc_html__( '2 Slides', 'zamzam-hotel-booking' ),
					'3' => esc_html__( '3 Slides', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'slider_effect',
			[
				'label'   => esc_html__( 'Transition Effect', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slide',
				'options' => [
					'slide'     => esc_html__( 'Slide', 'zamzam-hotel-booking' ),
					'fade'      => esc_html__( 'Fade', 'zamzam-hotel-booking' ),
					'coverflow' => esc_html__( 'Coverflow', 'zamzam-hotel-booking' ),
					'cards'     => esc_html__( 'Cards Stack', 'zamzam-hotel-booking' ),
					'creative'  => esc_html__( 'Creative', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'slider_speed',
			[
				'label'   => esc_html__( 'Transition Speed (ms)', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 700,
				'min'     => 200,
				'max'     => 3000,
				'step'    => 100,
			]
		);

		$this->add_control(
			'slider_loop',
			[
				'label'        => esc_html__( 'Infinite Loop', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Off', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'true',
			]
		);

		$this->add_control(
			'slider_center_mode',
			[
				'label'        => esc_html__( 'Center Mode', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Off', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'false',
			]
		);

		$this->add_control(
			'slider_grab_cursor',
			[
				'label'        => esc_html__( 'Grab Cursor', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Off', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'true',
			]
		);

		$this->add_control(
			'heading_autoplay',
			[
				'label'     => esc_html__( 'Autoplay', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'slider_autoplay',
			[
				'label'        => esc_html__( 'Enable Autoplay', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Off', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'true',
			]
		);

		$this->add_control(
			'slider_interval',
			[
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 3800,
				'min'       => 1000,
				'max'       => 12000,
				'step'      => 200,
				'condition' => [
					'slider_autoplay' => 'true',
				],
			]
		);

		$this->add_control(
			'slider_stop_on_hover',
			[
				'label'        => esc_html__( 'Pause on Hover', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'true',
				'condition'    => [
					'slider_autoplay' => 'true',
				],
			]
		);

		$this->add_control(
			'slider_stop_on_interaction',
			[
				'label'        => esc_html__( 'Stop on Interaction', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'false',
				'condition'    => [
					'slider_autoplay' => 'true',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 04. Navigation & Pagination
	 */
	protected function register_content_nav_controls() {
		$this->start_controls_section(
			'section_navigation',
			[
				'label' => esc_html__( '04. Navigation & Pagination', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'slider_nav',
			[
				'label'        => esc_html__( 'Show Arrows', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'true',
			]
		);

		$this->add_control(
			'nav_position',
			[
				'label'     => esc_html__( 'Arrow Position', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'sides',
				'options'   => [
					'sides'         => esc_html__( 'Left & Right Sides', 'zamzam-hotel-booking' ),
					'top-right'     => esc_html__( 'Top Right Header', 'zamzam-hotel-booking' ),
					'bottom-center' => esc_html__( 'Bottom Center', 'zamzam-hotel-booking' ),
				],
				'condition' => [
					'slider_nav' => 'true',
				],
			]
		);

		$this->add_control(
			'nav_prev_icon',
			[
				'label'     => esc_html__( 'Previous Icon', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-chevron-left',
					'library' => 'fa-solid',
				],
				'condition' => [
					'slider_nav' => 'true',
				],
			]
		);

		$this->add_control(
			'nav_next_icon',
			[
				'label'     => esc_html__( 'Next Icon', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-chevron-right',
					'library' => 'fa-solid',
				],
				'condition' => [
					'slider_nav' => 'true',
				],
			]
		);

		$this->add_control(
			'heading_dots',
			[
				'label'     => esc_html__( 'Pagination Dots', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'slider_dots',
			[
				'label'        => esc_html__( 'Show Dots', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'true',
				'default'      => 'true',
			]
		);

		$this->add_control(
			'dots_style',
			[
				'label'     => esc_html__( 'Dot Style', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'pills',
				'options'   => [
					'pills' => esc_html__( 'Expanding Pills (Modern)', 'zamzam-hotel-booking' ),
					'dots'  => esc_html__( 'Classic Dots', 'zamzam-hotel-booking' ),
					'bars'  => esc_html__( 'Slim Bars', 'zamzam-hotel-booking' ),
				],
				'condition' => [
					'slider_dots' => 'true',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 05. Image & Badges
	 */
	protected function register_content_media_controls() {
		$this->start_controls_section(
			'section_media',
			[
				'label' => esc_html__( '05. Image & Badges', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'thumbnail',
				'default' => 'large',
			]
		);

		$this->add_responsive_control(
			'image_aspect_ratio',
			[
				'label'     => esc_html__( 'Image Aspect Ratio', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '16 / 10',
				'options'   => [
					'4 / 3'   => esc_html__( '4:3 (Standard)', 'zamzam-hotel-booking' ),
					'3 / 2'   => esc_html__( '3:2 (Editorial)', 'zamzam-hotel-booking' ),
					'16 / 10' => esc_html__( '16:10 (Modern Wide)', 'zamzam-hotel-booking' ),
					'16 / 9'  => esc_html__( '16:9 (Cinema)', 'zamzam-hotel-booking' ),
					'1 / 1'   => esc_html__( '1:1 (Square)', 'zamzam-hotel-booking' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern:not(.zamhb-slider-style-style3) .zamhb-s-media' => 'aspect-ratio: {{VALUE}};',
				],
				'condition' => [
					'zamhb_slider_style!' => 'style3',
				],
			]
		);

		$this->add_control(
			'image_hover_zoom',
			[
				'label'        => esc_html__( 'Hover Zoom Effect', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Off', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'heading_badges',
			[
				'label'     => esc_html__( 'Badges', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'show_category_badge',
			[
				'label'        => esc_html__( 'Show Category Pill', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'show_badge',
			[
				'label'        => esc_html__( 'Show Featured Badge', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label'     => esc_html__( 'Badge Text', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Featured', 'zamzam-hotel-booking' ),
				'condition' => [
					'show_badge' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_capacity_overlay',
			[
				'label'        => esc_html__( 'Show Guest Count Badge', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 06. Content Elements
	 */
	protected function register_content_body_controls() {
		$this->start_controls_section(
			'section_content_elements',
			[
				'label' => esc_html__( '06. Content Elements', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__( 'Title HTML Tag', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'div' => 'div',
				],
			]
		);

		$this->add_control(
			'show_excerpt',
			[
				'label'        => esc_html__( 'Show Excerpt', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$this->add_control(
			'excerpt_length',
			[
				'label'     => esc_html__( 'Excerpt Words', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 16,
				'min'       => 5,
				'max'       => 80,
				'condition' => [
					'show_excerpt' => 'yes',
				],
			]
		);

		$this->add_control(
			'heading_pills',
			[
				'label'     => esc_html__( 'Amenities & Features', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'show_info_pills',
			[
				'label'        => esc_html__( 'Show Info Pills', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'info_pills_limit',
			[
				'label'     => esc_html__( 'Max Pills', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 3,
				'min'       => 1,
				'max'       => 8,
				'condition' => [
					'show_info_pills' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_info_icons',
			[
				'label'        => esc_html__( 'Show Icons in Pills', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'show_info_pills' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_all_features_icons',
			[
				'label'        => esc_html__( 'Show Full Feature List', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'zamhb_slider_style!' => 'style3',
				],
				'separator'    => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 07. Pricing & Button
	 */
	protected function register_content_pricing_button_controls() {
		$this->start_controls_section(
			'section_pricing_button',
			[
				'label' => esc_html__( '07. Pricing & Button', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_price',
			[
				'label'        => esc_html__( 'Show Price', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'pricing_prefix',
			[
				'label'     => esc_html__( 'Price Prefix', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'From', 'zamzam-hotel-booking' ),
				'condition' => [
					'show_price' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_periodicity',
			[
				'label'        => esc_html__( 'Show Periodicity (e.g. / night)', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => [
					'show_price' => 'yes',
				],
			]
		);

		$this->add_control(
			'heading_btn',
			[
				'label'     => esc_html__( 'Action Button', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Show Button', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label'     => esc_html__( 'Button Text', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'View Room', 'zamzam-hotel-booking' ),
				'condition' => [
					'show_button' => 'yes',
				],
			]
		);

		$this->add_control(
			'btn_icon',
			[
				'label'     => esc_html__( 'Button Icon', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				],
				'condition' => [
					'show_button' => 'yes',
				],
			]
		);

		$this->add_control(
			'btn_icon_position',
			[
				'label'     => esc_html__( 'Icon Position', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'after',
				'options'   => [
					'before' => esc_html__( 'Before Text', 'zamzam-hotel-booking' ),
					'after'  => esc_html__( 'After Text', 'zamzam-hotel-booking' ),
				],
				'condition' => [
					'show_button' => 'yes',
				],
			]
		);

		$this->add_control(
			'open_new_tab',
			[
				'label'        => esc_html__( 'Open in New Tab', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'show_button' => 'yes',
				],
			]
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * STYLE TAB
	 * ===================================================================== */

	/**
	 * 01. Card Box
	 */
	protected function register_style_card_controls() {
		$this->start_controls_section(
			'style_card',
			[
				'label' => esc_html__( '01. Card Box', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 's_card_tabs' );

		$this->start_controls_tab(
			's_card_normal',
			[ 'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			's_card_hover',
			[ 'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ) ]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'card_border_hover',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow_hover',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card:hover',
			]
		);

		$this->add_control(
			'card_hover_lift',
			[
				'label'      => esc_html__( 'Hover Lift (Y)', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => -20, 'max' => 0 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card:hover' => 'transform: translateY({{SIZE}}{{UNIT}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'card_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'content_padding',
			[
				'label'      => esc_html__( 'Content Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Image & Badges
	 */
	protected function register_style_media_badge_controls() {
		$this->start_controls_section(
			'style_media_badge',
			[
				'label' => esc_html__( '02. Image & Badges', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_radius',
			[
				'label'      => esc_html__( 'Image Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'image_filters',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-media img',
			]
		);

		$this->add_control(
			'heading_s_cat_pill',
			[
				'label'     => esc_html__( 'Category Pill', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'cat_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-category' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cat_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-category' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'heading_s_badge',
			[
				'label'     => esc_html__( 'Featured Badge', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'badge_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-badge' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'badge_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-badge' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 03. Title & Excerpt
	 */
	protected function register_style_title_excerpt_controls() {
		$this->start_controls_section(
			'style_title_excerpt',
			[
				'label' => esc_html__( '03. Title & Excerpt', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label'     => esc_html__( 'Title Hover Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-title a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-title',
			]
		);

		$this->add_responsive_control(
			'title_spacing',
			[
				'label'      => esc_html__( 'Title Bottom Spacing', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 48 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Excerpt Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'excerpt_typography',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-desc',
			]
		);

		$this->add_control(
			'excerpt_line_clamp',
			[
				'label'     => esc_html__( 'Max Lines', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '2',
				'options'   => [
					'none' => esc_html__( 'No Limit', 'zamzam-hotel-booking' ),
					'2'    => esc_html__( '2 Lines', 'zamzam-hotel-booking' ),
					'3'    => esc_html__( '3 Lines', 'zamzam-hotel-booking' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-desc' => '-webkit-line-clamp: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 04. Info Pills & Features
	 */
	protected function register_style_pills_features_controls() {
		$this->start_controls_section(
			'style_pills',
			[
				'label' => esc_html__( '04. Info Pills & Features', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'pill_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-pills .capacity' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-pills .info-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-pills .capacity' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'pill_border',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-pills .capacity',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'pill_typography',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-pills .capacity',
			]
		);

		$this->add_responsive_control(
			'pill_gap',
			[
				'label'      => esc_html__( 'Gap', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 24 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-pills' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 05. Pricing Footer
	 */
	protected function register_style_pricing_controls() {
		$this->start_controls_section(
			'style_pricing',
			[
				'label' => esc_html__( '05. Pricing Footer', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'footer_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-footer' => 'border-top-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'prefix_color',
			[
				'label'     => esc_html__( 'Prefix Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-footer .label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'price_color',
			[
				'label'     => esc_html__( 'Price Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-footer .price' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_typography',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-footer .price',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 06. Action Button
	 */
	protected function register_style_button_controls() {
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( '06. Action Button', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn',
			]
		);

		$this->start_controls_tabs( 's_btn_tabs' );

		$this->start_controls_tab(
			's_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'btn_border',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			's_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'btn_border_hover',
				'selector' => '{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn:hover',
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'btn_padding',
			[
				'label'      => esc_html__( 'Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-room-slider-modern .zamhb-s-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 07. Navigation Arrows
	 */
	protected function register_style_arrows_controls() {
		$this->start_controls_section(
			'style_arrows',
			[
				'label'     => esc_html__( '07. Navigation Arrows', 'zamzam-hotel-booking' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_nav' => 'true',
				],
			]
		);

		$this->add_responsive_control(
			'arrow_size',
			[
				'label'      => esc_html__( 'Button Size', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 30, 'max' => 72 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-s-nav-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'arrow_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 10, 'max' => 32 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-s-nav-btn'     => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .zamhb-s-nav-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( 's_arrow_tabs' );

		$this->start_controls_tab(
			's_arrow_normal',
			[ 'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'arrow_color',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-s-nav-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-s-nav-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'arrow_border',
				'selector' => '{{WRAPPER}} .zamhb-s-nav-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			's_arrow_hover',
			[ 'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'arrow_color_hover',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-s-nav-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg_hover',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-s-nav-btn:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'arrow_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-s-nav-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 08. Pagination Dots
	 */
	protected function register_style_dots_controls() {
		$this->start_controls_section(
			'style_dots',
			[
				'label'     => esc_html__( '08. Pagination Dots', 'zamzam-hotel-booking' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'slider_dots' => 'true',
				],
			]
		);

		$this->add_control(
			'dots_color',
			[
				'label'     => esc_html__( 'Dot Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-s-pagination .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dots_active_color',
			[
				'label'     => esc_html__( 'Active Dot Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-s-pagination .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'dots_top_gap',
			[
				'label'      => esc_html__( 'Top Spacing', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-s-pagination' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'dots_gap',
			[
				'label'      => esc_html__( 'Gap Between Dots', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 2, 'max' => 24 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-s-pagination .swiper-pagination' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * RENDER
	 * ===================================================================== */

	/**
	 * Render arrow controls markup.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $unique   Unique instance ID.
	 */
	protected function render_arrows( array $settings, string $unique ) {
		?>
		<div class="zamhb-s-nav zamhb-s-nav-<?php echo esc_attr( $unique ); ?>">
			<button type="button" class="zamhb-s-nav-btn swiper-button-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'zamzam-hotel-booking' ); ?>">
				<?php
				if ( ! empty( $settings['nav_prev_icon']['value'] ) ) {
					Icons_Manager::render_icon( $settings['nav_prev_icon'], [ 'aria-hidden' => 'true' ] );
				} else {
					echo '<i class="fas fa-chevron-left" aria-hidden="true"></i>';
				}
				?>
			</button>
			<button type="button" class="zamhb-s-nav-btn swiper-button-next" aria-label="<?php esc_attr_e( 'Next slide', 'zamzam-hotel-booking' ); ?>">
				<?php
				if ( ! empty( $settings['nav_next_icon']['value'] ) ) {
					Icons_Manager::render_icon( $settings['nav_next_icon'], [ 'aria-hidden' => 'true' ] );
				} else {
					echo '<i class="fas fa-chevron-right" aria-hidden="true"></i>';
				}
				?>
			</button>
		</div>
		<?php
	}

	/**
	 * Render widget markup.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$unique              = wp_rand( 1000, 99999 );
		$slider_style        = in_array( $settings['zamhb_slider_style'] ?? 'style1', [ 'style1', 'style2', 'style3' ], true ) ? $settings['zamhb_slider_style'] : 'style1';
		$nav_on              = ( $settings['slider_nav'] ?? 'true' ) === 'true';
		$nav_pos             = in_array( $settings['nav_position'] ?? 'sides', [ 'sides', 'top-right', 'bottom-center' ], true ) ? $settings['nav_position'] : 'sides';
		$dots_on             = ( $settings['slider_dots'] ?? 'true' ) === 'true';
		$dots_style          = in_array( $settings['dots_style'] ?? 'pills', [ 'pills', 'dots', 'bars' ], true ) ? $settings['dots_style'] : 'pills';
		$thumbnail_size      = ! empty( $settings['thumbnail_size'] ) ? $settings['thumbnail_size'] : 'large';
		$excerpt_length      = ! empty( $settings['excerpt_length'] ) ? (int) $settings['excerpt_length'] : 16;
		$allowed_title_tags  = [ 'h2', 'h3', 'h4', 'h5', 'div' ];
		$title_tag           = in_array( $settings['title_tag'] ?? 'h3', $allowed_title_tags, true ) ? $settings['title_tag'] : 'h3';
		$show_excerpt        = ( $settings['show_excerpt'] ?? 'yes' ) === 'yes';
		$show_info_pills     = ( $settings['show_info_pills'] ?? 'yes' ) === 'yes';
		$info_pills_limit    = max( 1, (int) ( $settings['info_pills_limit'] ?? 3 ) );
		$show_info_icons     = ( $settings['show_info_icons'] ?? 'yes' ) === 'yes';
		$show_all_features   = ( 'style3' !== $slider_style ) && ( $settings['show_all_features_icons'] ?? 'no' ) === 'yes';
		$show_category_badge = ( $settings['show_category_badge'] ?? 'yes' ) === 'yes';
		$show_badge          = ( $settings['show_badge'] ?? 'no' ) === 'yes' && ! empty( $settings['badge_text'] );
		$show_capacity_badge = ( $settings['show_capacity_overlay'] ?? 'yes' ) === 'yes';
		$show_price          = ( $settings['show_price'] ?? 'yes' ) === 'yes';
		$show_periodicity    = ( $settings['show_periodicity'] ?? 'yes' ) === 'yes';
		$pricing_prefix      = $settings['pricing_prefix'] ?? '';
		$show_button         = ( $settings['show_button'] ?? 'yes' ) === 'yes';
		$btn_text            = $settings['btn_text'] ?? esc_html__( 'View Room', 'zamzam-hotel-booking' );
		$btn_icon_pos        = $settings['btn_icon_position'] ?? 'after';
		$link_target         = ( $settings['open_new_tab'] ?? 'no' ) === 'yes' ? ' target="_blank" rel="noopener noreferrer"' : '';
		$hover_zoom_class    = ( $settings['image_hover_zoom'] ?? 'yes' ) === 'yes' ? ' zamhb-hover-zoom' : '';
		$equal_height_class  = ( $settings['equal_height'] ?? 'yes' ) === 'yes' ? ' zamhb-equal-height' : '';

		$query = ZAMHB_Widget_Helper::get_accomodations_query(
			[
				'per_page' => $settings['per_page'] ?? 8,
				'orderby'  => $settings['room_orderby'] ?? 'date',
				'order'    => $settings['room_order'] ?? 'DESC',
				'offset'   => $settings['room_offset'] ?? 0,
				'category' => $settings['category'] ?? [],
			]
		);

		$wrapper_classes = sprintf(
			'zamhb-widget-shell zamhb-room-slider-modern zamhb-slider-style-%s zamhb-nav-pos-%s zamhb-dots-%s%s%s',
			esc_attr( $slider_style ),
			esc_attr( $nav_pos ),
			esc_attr( $dots_style ),
			$hover_zoom_class,
			$equal_height_class
		);
		?>
		<div class="<?php echo esc_attr( $wrapper_classes ); ?>">
			<?php if ( $query->have_posts() ) : ?>

				<?php if ( $nav_on && 'top-right' === $nav_pos ) : ?>
					<div class="zamhb-s-topbar">
						<?php $this->render_arrows( $settings, (string) $unique ); ?>
					</div>
				<?php endif; ?>

				<div class="zamhb-s-stage">
					<div class="swiper zamhb-room-swiper-<?php echo esc_attr( $unique ); ?>">
						<div class="swiper-wrapper">
							<?php
							while ( $query->have_posts() ) :
								$query->the_post();
								$accomodation_id = (int) get_the_ID();
								$room            = ZAMHB_Widget_Helper::get_room_card_data( $accomodation_id, $thumbnail_size, $excerpt_length );
								$terms           = $show_category_badge ? get_the_terms( $accomodation_id, 'zamhb_category' ) : [];
								$first_cat       = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : '';
								?>
								<div class="swiper-slide">
									<article class="zamhb-s-card">
										<div class="zamhb-s-media">
											<a href="<?php echo esc_url( $room['url'] ); ?>" class="zamhb-s-media-link" aria-label="<?php echo esc_attr( $room['title'] ); ?>"<?php echo $link_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
												<img src="<?php echo esc_url( $room['thumbnail'] ); ?>" alt="<?php echo esc_attr( $room['title'] ); ?>" loading="lazy" />
											</a>

											<?php if ( 'style3' === $slider_style ) : ?>
												<span class="zamhb-s-gradient" aria-hidden="true"></span>
											<?php endif; ?>

											<?php if ( $show_badge ) : ?>
												<span class="zamhb-s-badge"><?php echo esc_html( $settings['badge_text'] ); ?></span>
											<?php endif; ?>

											<?php if ( $show_category_badge && '' !== $first_cat ) : ?>
												<span class="zamhb-s-category"><?php echo esc_html( $first_cat ); ?></span>
											<?php endif; ?>

											<?php if ( $show_capacity_badge && '' !== (string) $room['total_capacity'] ) : ?>
												<span class="zamhb-s-capacity-badge">
													<i class="fas fa-user-friends" aria-hidden="true"></i>
													<?php echo esc_html( $room['total_capacity'] ); ?>
												</span>
											<?php endif; ?>
										</div>

										<div class="zamhb-s-body">
											<<?php echo esc_attr( $title_tag ); ?> class="zamhb-s-title">
												<a href="<?php echo esc_url( $room['url'] ); ?>"<?php echo $link_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
													<?php echo esc_html( $room['title'] ); ?>
												</a>
											</<?php echo esc_attr( $title_tag ); ?>>

											<?php if ( $show_excerpt && ! empty( $room['excerpt'] ) ) : ?>
												<p class="zamhb-s-desc"><?php echo esc_html( $room['excerpt'] ); ?></p>
											<?php endif; ?>

											<?php if ( $show_info_pills && ! empty( $room['info_items'] ) ) : ?>
												<div class="zamhb-s-pills">
													<?php
													echo wp_kses_post(
														ZAMHB_Widget_Helper::render_info_pills( $room['info_items'], $info_pills_limit, $show_info_icons )
													);
													do_action( 'zamhb_after_capacities_info_html', $accomodation_id, $room['settings'] );
													?>
												</div>
											<?php endif; ?>

											<?php if ( $show_all_features && ! empty( $room['info_items'] ) ) : ?>
												<div class="zamhb-s-features">
													<?php foreach ( $room['info_items'] as $feature ) : ?>
														<?php
														$feature_title = isset( $feature['info_title'] ) ? trim( (string) $feature['info_title'] ) : '';
														if ( '' === $feature_title ) {
															continue;
														}
														?>
														<span class="feature">
															<?php if ( ! empty( $feature['info_icon'] ) ) : ?>
																<i class="icon <?php echo esc_attr( $feature['info_icon'] ); ?>" aria-hidden="true"></i>
															<?php endif; ?>
															<span><?php echo esc_html( $feature_title ); ?></span>
														</span>
													<?php endforeach; ?>
												</div>
											<?php endif; ?>

											<?php if ( $show_price || $show_button ) : ?>
												<div class="zamhb-s-footer">
													<?php if ( $show_price && ! empty( $room['numeric_price'] ) ) : ?>
														<div class="price-wrap">
															<?php if ( '' !== $pricing_prefix ) : ?>
																<span class="label"><?php echo esc_html( $pricing_prefix ); ?></span>
															<?php endif; ?>
															<span class="price">
																<?php echo wp_kses_post( $room['price_html'] ); ?>
																<?php if ( $show_periodicity ) : ?>
																	<?php echo wp_kses_post( $room['periodicity_html'] ); ?>
																<?php endif; ?>
															</span>
														</div>
													<?php endif; ?>

													<?php if ( $show_button ) : ?>
														<a class="zamhb-s-btn" href="<?php echo esc_url( $room['url'] ); ?>"<?php echo $link_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
															<?php if ( 'before' === $btn_icon_pos && ! empty( $settings['btn_icon']['value'] ) ) : ?>
																<span class="zamhb-btn-icon"><?php Icons_Manager::render_icon( $settings['btn_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
															<?php endif; ?>
															<span><?php echo esc_html( $btn_text ); ?></span>
															<?php if ( 'after' === $btn_icon_pos && ! empty( $settings['btn_icon']['value'] ) ) : ?>
																<span class="zamhb-btn-icon"><?php Icons_Manager::render_icon( $settings['btn_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
															<?php endif; ?>
														</a>
													<?php endif; ?>
												</div>
											<?php endif; ?>
										</div>
									</article>
								</div>
								<?php
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</div>

					<?php if ( $nav_on && 'sides' === $nav_pos ) : ?>
						<?php $this->render_arrows( $settings, (string) $unique ); ?>
					<?php endif; ?>
				</div>

				<?php if ( $dots_on || ( $nav_on && 'bottom-center' === $nav_pos ) ) : ?>
					<div class="zamhb-s-controls-bottom">
						<?php if ( $dots_on ) : ?>
							<div class="zamhb-s-pagination zamhb-s-pagination-<?php echo esc_attr( $unique ); ?>">
								<div class="swiper-pagination"></div>
							</div>
						<?php endif; ?>
						<?php if ( $nav_on && 'bottom-center' === $nav_pos ) : ?>
							<?php $this->render_arrows( $settings, (string) $unique ); ?>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php
				$slider_selector = '.zamhb-room-swiper-' . $unique;
				$options         = ZAMHB_Widget_Helper::build_swiper_options(
					[
						'col_xl'               => ! empty( $settings['col_xl'] ) ? $settings['col_xl'] : 3,
						'col_lg'               => ! empty( $settings['col_lg'] ) ? $settings['col_lg'] : 3,
						'col_md'               => ! empty( $settings['col_md'] ) ? $settings['col_md'] : 2,
						'col_sm'               => ! empty( $settings['col_sm'] ) ? $settings['col_sm'] : 2,
						'col_xs'               => ! empty( $settings['col_xs'] ) ? $settings['col_xs'] : 1,
						'item_gap'             => isset( $settings['item_gap'] ) ? (int) $settings['item_gap'] : 24,
						'speed'                => ! empty( $settings['slider_speed'] ) ? (int) $settings['slider_speed'] : 700,
						'interval'             => ! empty( $settings['slider_interval'] ) ? (int) $settings['slider_interval'] : 3800,
						'autoplay'             => ( $settings['slider_autoplay'] ?? 'true' ) === 'true' ? 'true' : 'false',
						'pause_on_hover'       => ( $settings['slider_stop_on_hover'] ?? 'true' ) === 'true' ? 'true' : 'false',
						'pause_on_interaction' => ( $settings['slider_stop_on_interaction'] ?? 'false' ) === 'true' ? 'true' : 'false',
						'dots'                 => $dots_on ? 'true' : 'false',
						'nav'                  => $nav_on ? 'true' : 'false',
						'loop'                 => ( $settings['slider_loop'] ?? 'true' ) === 'true' ? 'true' : 'false',
						'center_mode'          => ( $settings['slider_center_mode'] ?? 'false' ) === 'true' ? 'true' : 'false',
						'effect'               => $settings['slider_effect'] ?? 'slide',
					],
					$slider_selector
				);

				$options['slidesPerGroup'] = ! empty( $settings['slides_per_group'] ) ? (int) $settings['slides_per_group'] : 1;
				$options['grabCursor']     = ( $settings['slider_grab_cursor'] ?? 'true' ) === 'true';

				if ( $nav_on ) {
					$options['navigation'] = [
						'nextEl' => '.zamhb-s-nav-' . $unique . ' .swiper-button-next',
						'prevEl' => '.zamhb-s-nav-' . $unique . ' .swiper-button-prev',
					];
				}
				if ( $dots_on ) {
					$options['pagination'] = [
						'el'        => '.zamhb-s-pagination-' . $unique . ' .swiper-pagination',
						'clickable' => true,
					];
				}

				zamhb_print_swiper_config( $slider_selector, $options );
				?>
			<?php else : ?>
				<div class="zamhb-grid-empty">
					<p><?php echo esc_html( $settings['empty_text'] ?? esc_html__( 'No accommodations found.', 'zamzam-hotel-booking' ) ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
