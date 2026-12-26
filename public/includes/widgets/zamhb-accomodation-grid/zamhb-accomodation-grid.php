<?php
/**
 * Elementor Accommodation Grid Widget.
 *
 * Displays published Zamzam Hotel Booking accommodations in a responsive,
 * modern card grid with serialized Elementor controls.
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
 * Zamhb_Room_Grid_Widget
 */
class Zamhb_Room_Grid_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zamhb-accomodation-grid';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Accommodation Grid', 'zamzam-hotel-booking' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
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
		return [ 'hotel', 'room', 'accommodation', 'grid', 'booking', 'zamzam' ];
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
		$this->register_content_layout_controls();
		$this->register_content_query_controls();
		$this->register_content_media_controls();
		$this->register_content_body_controls();
		$this->register_content_pricing_button_controls();
		$this->register_content_pagination_controls();

		$this->register_style_card_controls();
		$this->register_style_media_badge_controls();
		$this->register_style_title_excerpt_controls();
		$this->register_style_pills_features_controls();
		$this->register_style_pricing_controls();
		$this->register_style_button_controls();
		$this->register_style_pagination_controls();
	}

	/* =====================================================================
	 * CONTENT TAB
	 * ===================================================================== */

	/**
	 * 01. Layout & Style
	 */
	protected function register_content_layout_controls() {
		$this->start_controls_section(
			'section_layout',
			[
				'label' => esc_html__( '01. Layout & Style', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'zamhb_grid_style',
			[
				'label'   => esc_html__( 'Card Design', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => esc_html__( 'Style 1 — Classic Modern', 'zamzam-hotel-booking' ),
					'2' => esc_html__( 'Style 2 — Minimal Editorial', 'zamzam-hotel-booking' ),
					'3' => esc_html__( 'Style 3 — Featured Luxury', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__( 'Columns', 'zamzam-hotel-booking' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [
					'1' => esc_html__( '1 Column', 'zamzam-hotel-booking' ),
					'2' => esc_html__( '2 Columns', 'zamzam-hotel-booking' ),
					'3' => esc_html__( '3 Columns', 'zamzam-hotel-booking' ),
					'4' => esc_html__( '4 Columns', 'zamzam-hotel-booking' ),
					'5' => esc_html__( '5 Columns', 'zamzam-hotel-booking' ),
					'6' => esc_html__( '6 Columns', 'zamzam-hotel-booking' ),
				],
				'selectors'      => [
					'{{WRAPPER}} .zamhb-accomodation-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				],
				'separator'      => 'before',
			]
		);

		$this->add_responsive_control(
			'column_gap',
			[
				'label'      => esc_html__( 'Column Gap', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 80 ],
					'rem' => [ 'min' => 0, 'max' => 5, 'step' => 0.25 ],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 24,
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'row_gap',
			[
				'label'      => esc_html__( 'Row Gap', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'rem' ],
				'range'      => [
					'px'  => [ 'min' => 0, 'max' => 80 ],
					'rem' => [ 'min' => 0, 'max' => 5, 'step' => 0.25 ],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 24,
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_aspect_ratio',
			[
				'label'     => esc_html__( 'Image Aspect Ratio', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '4 / 3',
				'options'   => [
					'4 / 3'  => esc_html__( '4:3 (Standard)', 'zamzam-hotel-booking' ),
					'3 / 2'  => esc_html__( '3:2 (Editorial)', 'zamzam-hotel-booking' ),
					'16 / 10' => esc_html__( '16:10 (Wide)', 'zamzam-hotel-booking' ),
					'16 / 9' => esc_html__( '16:9 (Cinema)', 'zamzam-hotel-booking' ),
					'1 / 1'  => esc_html__( '1:1 (Square)', 'zamzam-hotel-booking' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zamhb-modern-card .image-wrapper' => 'aspect-ratio: {{VALUE}};',
				],
				'separator' => 'before',
			]
		);

		$this->add_control(
			'card_equal_height',
			[
				'label'        => esc_html__( 'Equal Height Cards', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .zamhb-accomodation-grid' => 'align-items: stretch;',
				],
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
				'description' => esc_html__( 'Leave empty to display all accommodation categories.', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_control(
			'per_page',
			[
				'label'       => esc_html__( 'Posts Per Page', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 6,
				'min'         => -1,
				'max'         => 100,
				'description' => esc_html__( 'Set -1 to show all accommodations.', 'zamzam-hotel-booking' ),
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
				'label'     => esc_html__( 'Offset', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 0,
				'min'       => 0,
				'max'       => 100,
				'condition' => [
					'show_pagination!' => 'yes',
				],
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
	 * 03. Image & Badges
	 */
	protected function register_content_media_controls() {
		$this->start_controls_section(
			'section_media',
			[
				'label' => esc_html__( '03. Image & Badges', 'zamzam-hotel-booking' ),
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

		$this->add_control(
			'image_hover_zoom',
			[
				'label'        => esc_html__( 'Hover Zoom Effect', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Off', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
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
				'default'      => 'yes',
				'condition'    => [
					'zamhb_grid_style' => '3',
				],
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label'     => esc_html__( 'Badge Text', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Best Seller', 'zamzam-hotel-booking' ),
				'condition' => [
					'zamhb_grid_style' => '3',
					'show_badge'       => 'yes',
				],
			]
		);

		$this->add_control(
			'show_capacity_overlay',
			[
				'label'        => esc_html__( 'Show Guest Count on Image', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 04. Content Elements
	 */
	protected function register_content_body_controls() {
		$this->start_controls_section(
			'section_content_elements',
			[
				'label' => esc_html__( '04. Content Elements', 'zamzam-hotel-booking' ),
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
				'default'   => 18,
				'min'       => 5,
				'max'       => 100,
				'condition' => [
					'show_excerpt' => 'yes',
				],
			]
		);

		$this->add_control(
			'heading_info_pills',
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
			'show_all_features',
			[
				'label'        => esc_html__( 'Show Full Feature List', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 05. Pricing & Button
	 */
	protected function register_content_pricing_button_controls() {
		$this->start_controls_section(
			'section_pricing_button',
			[
				'label' => esc_html__( '05. Pricing & Button', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading_price',
			[
				'label' => esc_html__( 'Pricing', 'zamzam-hotel-booking' ),
				'type'  => Controls_Manager::HEADING,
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
			'heading_button',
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
				'default'   => esc_html__( 'View Details', 'zamzam-hotel-booking' ),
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

	/**
	 * 06. Pagination
	 */
	protected function register_content_pagination_controls() {
		$this->start_controls_section(
			'section_pagination',
			[
				'label' => esc_html__( '06. Pagination', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_pagination',
			[
				'label'        => esc_html__( 'Enable Pagination', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_responsive_control(
			'pagination_align',
			[
				'label'     => esc_html__( 'Alignment', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'flex-start' => [
						'title' => esc_html__( 'Left', 'zamzam-hotel-booking' ),
						'icon'  => 'eicon-text-align-left',
					],
					'center'     => [
						'title' => esc_html__( 'Center', 'zamzam-hotel-booking' ),
						'icon'  => 'eicon-text-align-center',
					],
					'flex-end'   => [
						'title' => esc_html__( 'Right', 'zamzam-hotel-booking' ),
						'icon'  => 'eicon-text-align-right',
					],
				],
				'default'   => 'center',
				'selectors' => [
					'{{WRAPPER}} .zamhb-grid-pagination .page-numbers' => 'justify-content: {{VALUE}};',
				],
				'condition' => [
					'show_pagination' => 'yes',
				],
			]
		);

		$this->add_control(
			'pagination_prev_text',
			[
				'label'     => esc_html__( 'Previous Text', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Prev', 'zamzam-hotel-booking' ),
				'condition' => [
					'show_pagination' => 'yes',
				],
			]
		);

		$this->add_control(
			'pagination_next_text',
			[
				'label'     => esc_html__( 'Next Text', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Next', 'zamzam-hotel-booking' ),
				'condition' => [
					'show_pagination' => 'yes',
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

		$this->start_controls_tabs( 'card_style_tabs' );

		$this->start_controls_tab(
			'card_style_normal',
			[
				'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'card_style_hover',
			[
				'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'card_border_hover',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow_hover',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card:hover',
			]
		);

		$this->add_control(
			'card_hover_lift',
			[
				'label'      => esc_html__( 'Hover Lift (Y)', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => -24, 'max' => 0 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card:hover' => 'transform: translateY({{SIZE}}{{UNIT}});',
				],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'card_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Card Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .item-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
			'style_image_badge',
			[
				'label' => esc_html__( '02. Image & Badges', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_border_radius',
			[
				'label'      => esc_html__( 'Image Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .image-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name'     => 'image_css_filters',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .image-wrapper img',
			]
		);

		$this->add_control(
			'heading_style_badge',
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
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .best-seller' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'badge_bg_color',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .best-seller' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'badge_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .best-seller',
			]
		);

		$this->add_responsive_control(
			'badge_padding',
			[
				'label'      => esc_html__( 'Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .best-seller' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'badge_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .best-seller' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'heading_style_cat_pill',
			[
				'label'     => esc_html__( 'Category Pill', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'cat_pill_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-card-category' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cat_pill_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-card-category' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'cat_pill_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-card-category',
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
			'heading_style_title',
			[
				'label' => esc_html__( 'Title', 'zamzam-hotel-booking' ),
				'type'  => Controls_Manager::HEADING,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .p-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label'     => esc_html__( 'Hover Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .p-title a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .p-title',
			]
		);

		$this->add_responsive_control(
			'title_margin_bottom',
			[
				'label'      => esc_html__( 'Bottom Spacing', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .p-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'heading_style_excerpt',
			[
				'label'     => esc_html__( 'Excerpt', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'excerpt_color',
			[
				'label'     => esc_html__( 'Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'excerpt_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .desc',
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
					'4'    => esc_html__( '4 Lines', 'zamzam-hotel-booking' ),
				],
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .desc' => '-webkit-line-clamp: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'excerpt_margin_bottom',
			[
				'label'      => esc_html__( 'Bottom Spacing', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 60 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .zamhb-modern-card .desc' => 'margin-bottom: {{SIZE}}{{UNIT}};',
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
			'style_info_pills',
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
					'{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity .info-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pill_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'pill_border',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity',
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'pill_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity',
			]
		);

		$this->add_responsive_control(
			'pill_gap',
			[
				'label'      => esc_html__( 'Gap Between Pills', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 30 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .capacities' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'pill_padding',
			[
				'label'      => esc_html__( 'Pill Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'pill_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .capacities .capacity' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'heading_style_all_features',
			[
				'label'     => esc_html__( 'Full Feature List', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'show_all_features' => 'yes',
				],
			]
		);

		$this->add_control(
			'all_features_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .all-features .feature' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_all_features' => 'yes',
				],
			]
		);

		$this->add_control(
			'all_features_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .all-features .feature .icon' => 'color: {{VALUE}};',
				],
				'condition' => [
					'show_all_features' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'all_features_icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 10, 'max' => 32 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .all-features .feature .icon' => 'font-size: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'show_all_features' => 'yes',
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
			'pricing_divider_color',
			[
				'label'     => esc_html__( 'Top Divider Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .pricing-info' => 'border-top-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'pricing_padding_top',
			[
				'label'      => esc_html__( 'Top Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 48 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .pricing-info' => 'padding-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'heading_price_prefix',
			[
				'label'     => esc_html__( 'Prefix', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'price_prefix_color',
			[
				'label'     => esc_html__( 'Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .pricing-info .label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_prefix_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .pricing-info .label',
			]
		);

		$this->add_control(
			'heading_price_amount',
			[
				'label'     => esc_html__( 'Price Amount', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'price_color',
			[
				'label'     => esc_html__( 'Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .pricing-info .price' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'price_typography',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .pricing-info .price',
			]
		);

		$this->add_control(
			'periodicity_color',
			[
				'label'     => esc_html__( 'Periodicity Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .pricing-info .zamhb-periodicity, {{WRAPPER}} .zamhb-accomodation-grid .pricing-info .price small' => 'color: {{VALUE}};',
				],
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
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn',
			]
		);

		$this->start_controls_tabs( 'btn_style_tabs' );

		$this->start_controls_tab(
			'btn_style_normal',
			[
				'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .details-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'btn_border',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'btn_style_hover',
			[
				'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-accomodation-grid .details-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'btn_border_hover',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow_hover',
				'selector' => '{{WRAPPER}} .zamhb-accomodation-grid .details-btn:hover',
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
					'{{WRAPPER}} .zamhb-accomodation-grid .details-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-accomodation-grid .details-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'btn_icon_gap',
			[
				'label'      => esc_html__( 'Icon Spacing', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 24 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-accomodation-grid .details-btn' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 07. Pagination
	 */
	protected function register_style_pagination_controls() {
		$this->start_controls_section(
			'style_pagination',
			[
				'label'     => esc_html__( '07. Pagination', 'zamzam-hotel-booking' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [
					'show_pagination' => 'yes',
				],
			]
		);

		$this->add_responsive_control(
			'pagination_spacing_top',
			[
				'label'      => esc_html__( 'Top Spacing', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 80 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-grid-pagination' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'pagination_item_gap',
			[
				'label'      => esc_html__( 'Item Gap', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 30 ],
				],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-grid-pagination .page-numbers' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'pagination_typography',
				'selector' => '{{WRAPPER}} .zamhb-grid-pagination .page-numbers li > *',
			]
		);

		$this->add_control(
			'pagination_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-grid-pagination .page-numbers a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagination_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-grid-pagination .page-numbers a' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagination_active_color',
			[
				'label'     => esc_html__( 'Active Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-grid-pagination .page-numbers .current, {{WRAPPER}} .zamhb-grid-pagination .page-numbers a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'pagination_active_bg',
			[
				'label'     => esc_html__( 'Active Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-grid-pagination .page-numbers .current, {{WRAPPER}} .zamhb-grid-pagination .page-numbers a:hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * RENDER
	 * ===================================================================== */

	/**
	 * Render widget markup.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$grid_style          = in_array( $settings['zamhb_grid_style'] ?? '1', [ '1', '2', '3' ], true ) ? $settings['zamhb_grid_style'] : '1';
		$thumbnail_size      = ! empty( $settings['thumbnail_size'] ) ? $settings['thumbnail_size'] : 'large';
		$excerpt_length      = ! empty( $settings['excerpt_length'] ) ? (int) $settings['excerpt_length'] : 18;
		$allowed_title_tags  = [ 'h2', 'h3', 'h4', 'h5', 'div' ];
		$title_tag           = in_array( $settings['title_tag'] ?? 'h3', $allowed_title_tags, true ) ? $settings['title_tag'] : 'h3';
		$show_pagination     = ( $settings['show_pagination'] ?? 'no' ) === 'yes';
		$show_excerpt        = ( $settings['show_excerpt'] ?? 'yes' ) === 'yes';
		$show_info_pills     = ( $settings['show_info_pills'] ?? 'yes' ) === 'yes';
		$info_pills_limit    = max( 1, (int) ( $settings['info_pills_limit'] ?? 3 ) );
		$show_info_icons     = ( $settings['show_info_icons'] ?? 'yes' ) === 'yes';
		$show_all_features   = ( $settings['show_all_features'] ?? 'no' ) === 'yes';
		$show_category_badge = ( $settings['show_category_badge'] ?? 'yes' ) === 'yes';
		$show_badge          = ( '3' === $grid_style ) && ( $settings['show_badge'] ?? 'yes' ) === 'yes' && ! empty( $settings['badge_text'] );
		$show_capacity_badge = ( $settings['show_capacity_overlay'] ?? 'no' ) === 'yes';
		$show_price          = ( $settings['show_price'] ?? 'yes' ) === 'yes';
		$show_periodicity    = ( $settings['show_periodicity'] ?? 'yes' ) === 'yes';
		$pricing_prefix      = $settings['pricing_prefix'] ?? '';
		$show_button         = ( $settings['show_button'] ?? 'yes' ) === 'yes';
		$btn_text            = $settings['btn_text'] ?? esc_html__( 'View Details', 'zamzam-hotel-booking' );
		$btn_icon_pos        = $settings['btn_icon_position'] ?? 'after';
		$link_target         = ( $settings['open_new_tab'] ?? 'no' ) === 'yes' ? ' target="_blank" rel="noopener noreferrer"' : '';
		$hover_zoom_class    = ( $settings['image_hover_zoom'] ?? 'yes' ) === 'yes' ? ' zamhb-hover-zoom' : '';

		$query = ZAMHB_Widget_Helper::get_accomodations_query(
			[
				'per_page'        => $settings['per_page'] ?? 6,
				'orderby'         => $settings['room_orderby'] ?? 'date',
				'order'           => $settings['room_order'] ?? 'DESC',
				'offset'          => $settings['room_offset'] ?? 0,
				'category'        => $settings['category'] ?? [],
				'show_pagination' => $show_pagination,
			]
		);

		$cols_desktop = ! empty( $settings['columns'] ) ? (int) $settings['columns'] : 3;
		$grid_classes = sprintf(
			'zamhb-accomodation-grid zamhb-cols-%d zamhb-grid-style-%s%s',
			$cols_desktop,
			esc_attr( $grid_style ),
			$hover_zoom_class
		);
		?>
		<div class="zamhb-widget-shell zamhb-widget-grid">
			<?php if ( $query->have_posts() ) : ?>
				<div class="<?php echo esc_attr( $grid_classes ); ?>">
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						$accomodation_id = (int) get_the_ID();
						$room            = ZAMHB_Widget_Helper::get_room_card_data( $accomodation_id, $thumbnail_size, $excerpt_length );
						$terms           = $show_category_badge ? get_the_terms( $accomodation_id, 'zamhb_category' ) : [];
						$first_cat       = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : '';
						$card_class      = 'grid-item zamhb-modern-card zamhb-style-' . $grid_style;
						?>
						<article class="<?php echo esc_attr( $card_class ); ?>">
							<div class="item-inner image-wrapper">
								<a href="<?php echo esc_url( $room['url'] ); ?>" class="zamhb-image-link" aria-label="<?php echo esc_attr( $room['title'] ); ?>"<?php echo $link_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<img src="<?php echo esc_url( $room['thumbnail'] ); ?>" alt="<?php echo esc_attr( $room['title'] ); ?>" loading="lazy" />
								</a>

								<?php if ( $show_badge ) : ?>
									<span class="best-seller"><?php echo esc_html( $settings['badge_text'] ); ?></span>
								<?php endif; ?>

								<?php if ( $show_category_badge && '' !== $first_cat ) : ?>
									<span class="zamhb-card-category"><?php echo esc_html( $first_cat ); ?></span>
								<?php endif; ?>

								<?php if ( $show_capacity_badge && '' !== (string) $room['total_capacity'] ) : ?>
									<span class="zamhb-card-capacity-badge">
										<i class="fas fa-user-friends" aria-hidden="true"></i>
										<?php echo esc_html( $room['total_capacity'] ); ?>
									</span>
								<?php endif; ?>
							</div>

							<div class="item-content">
								<<?php echo esc_attr( $title_tag ); ?> class="p-title">
									<a href="<?php echo esc_url( $room['url'] ); ?>"<?php echo $link_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<?php echo esc_html( $room['title'] ); ?>
									</a>
								</<?php echo esc_attr( $title_tag ); ?>>

								<?php if ( $show_excerpt && ! empty( $room['excerpt'] ) ) : ?>
									<p class="desc"><?php echo esc_html( $room['excerpt'] ); ?></p>
								<?php endif; ?>

								<?php if ( $show_info_pills && ! empty( $room['info_items'] ) ) : ?>
									<div class="capacities">
										<?php
										echo wp_kses_post(
											ZAMHB_Widget_Helper::render_info_pills( $room['info_items'], $info_pills_limit, $show_info_icons )
										);
										do_action( 'zamhb_after_capacities_info_html', $accomodation_id, $room['settings'] );
										?>
									</div>
								<?php endif; ?>

								<?php if ( $show_all_features && ! empty( $room['info_items'] ) ) : ?>
									<div class="all-features">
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
									<div class="pricing-info">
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
											<a class="details-btn" href="<?php echo esc_url( $room['url'] ); ?>"<?php echo $link_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php if ( $show_pagination && $query->max_num_pages > 1 ) : ?>
					<?php
					$current_page = max( 1, (int) ( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : get_query_var( 'page' ) ) );
					$pagination   = paginate_links(
						[
							'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
							'format'    => '?paged=%#%',
							'current'   => $current_page,
							'total'     => $query->max_num_pages,
							'type'      => 'list',
							'prev_text' => esc_html( $settings['pagination_prev_text'] ?? esc_html__( 'Prev', 'zamzam-hotel-booking' ) ),
							'next_text' => esc_html( $settings['pagination_next_text'] ?? esc_html__( 'Next', 'zamzam-hotel-booking' ) ),
						]
					);
					if ( $pagination ) :
						?>
						<nav class="zamhb-grid-pagination" aria-label="<?php esc_attr_e( 'Accommodations pagination', 'zamzam-hotel-booking' ); ?>">
							<?php echo wp_kses_post( $pagination ); ?>
						</nav>
					<?php endif; ?>
				<?php endif; ?>
			<?php else : ?>
				<div class="zamhb-grid-empty">
					<p><?php echo esc_html( $settings['empty_text'] ?? esc_html__( 'No accommodations found.', 'zamzam-hotel-booking' ) ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
