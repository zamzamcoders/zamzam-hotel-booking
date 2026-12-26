<?php
/**
 * Elementor Hotel Booking Form Widget.
 *
 * Modern, structured booking form wrapper with serialized Elementor controls,
 * three card designs, optional custom header, trust badges, and full field styling.
 *
 * @package Zamzam Hotel Booking
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Zamhb_Booking_Form_Widget
 */
class Zamhb_Booking_Form_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zamhb_booking_form';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Booking Form', 'zamzam-hotel-booking' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-form-horizontal';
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
		return [ 'hotel', 'booking', 'form', 'reservation', 'room', 'zamzam' ];
	}

	/**
	 * Fetch published accommodation options safely.
	 *
	 * @return array
	 */
	public function get_accomodations() {
		$options = [ '0' => esc_html__( 'Default (Auto Detect Room)', 'zamzam-hotel-booking' ) ];

		$posts = get_posts(
			[
				'post_type'      => 'zamhb_accomodation',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			]
		);

		if ( ! empty( $posts ) && is_array( $posts ) ) {
			foreach ( $posts as $post ) {
				$options[ (string) $post->ID ] = $post->post_title;
			}
		}

		return $options;
	}

	/**
	 * Register widget controls — serialized part by part.
	 */
	protected function register_controls() {
		// Content Tab.
		$this->register_content_general_controls();
		$this->register_content_header_trust_controls();

		// Style Tab.
		$this->register_style_container_controls();
		$this->register_style_header_controls();
		$this->register_style_fields_controls();
		$this->register_style_controls_services();
		$this->register_style_button_controls();
		$this->register_style_trust_controls();
	}

	/* =====================================================================
	 * CONTENT TAB
	 * ===================================================================== */

	/**
	 * 01. General & Layout
	 */
	protected function register_content_general_controls() {
		$this->start_controls_section(
			'section_general',
			[
				'label' => esc_html__( '01. General & Layout', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'card_design',
			[
				'label'       => esc_html__( 'Card Design', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'card',
				'label_block' => true,
				'options'     => [
					'card'    => esc_html__( 'Style 1 — Elevated Modern Card', 'zamzam-hotel-booking' ),
					'minimal' => esc_html__( 'Style 2 — Clean Minimal', 'zamzam-hotel-booking' ),
					'luxury'  => esc_html__( 'Style 3 — Luxury Accent Frame', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'form_style',
			[
				'label'   => esc_html__( 'Form Template', 'zamzam-hotel-booking' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'style-one',
				'options' => [
					'style-one' => esc_html__( 'Template 1', 'zamzam-hotel-booking' ),
					'style-two' => esc_html__( 'Template 2', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'accomodation_id',
			[
				'label'       => esc_html__( 'Accommodation', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->get_accomodations(),
				'default'     => '0',
				'label_block' => true,
				'separator'   => 'before',
				'description' => esc_html__( 'Default detects the current room page, or falls back to the first published room.', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_responsive_control(
			'max_width',
			[
				'label'      => esc_html__( 'Max Width', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 300, 'max' => 1200 ],
					'%'  => [ 'min' => 30, 'max' => 100 ],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-bf-modern' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'widget_align',
			[
				'label'     => esc_html__( 'Horizontal Alignment', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'0 auto 0 0' => [
						'title' => esc_html__( 'Left', 'zamzam-hotel-booking' ),
						'icon'  => 'eicon-h-align-left',
					],
					'0 auto'     => [
						'title' => esc_html__( 'Center', 'zamzam-hotel-booking' ),
						'icon'  => 'eicon-h-align-center',
					],
					'0 0 0 auto' => [
						'title' => esc_html__( 'Right', 'zamzam-hotel-booking' ),
						'icon'  => 'eicon-h-align-right',
					],
				],
				'default'   => '0 auto',
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern' => 'margin: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Header & Trust Badges
	 */
	protected function register_content_header_trust_controls() {
		$this->start_controls_section(
			'section_header_trust',
			[
				'label' => esc_html__( '02. Header & Trust Strip', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_header',
			[
				'label'        => esc_html__( 'Show Custom Header', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'header_icon',
			[
				'label'     => esc_html__( 'Header Icon', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-concierge-bell',
					'library' => 'fa-solid',
				],
				'condition' => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'custom_title',
			[
				'label'       => esc_html__( 'Title', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Book Your Stay', 'zamzam-hotel-booking' ),
				'label_block' => true,
				'condition'   => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'custom_subtitle',
			[
				'label'       => esc_html__( 'Subtitle', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Reserve directly for the best rate & instant confirmation.', 'zamzam-hotel-booking' ),
				'label_block' => true,
				'condition'   => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'     => esc_html__( 'Title HTML Tag', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'div' => 'div',
				],
				'condition' => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'heading_trust',
			[
				'label'     => esc_html__( 'Trust Strip', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'show_trust_strip',
			[
				'label'        => esc_html__( 'Show Trust Badges', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'trust_item_1',
			[
				'label'     => esc_html__( 'Badge 1', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Best Price Guarantee', 'zamzam-hotel-booking' ),
				'condition' => [ 'show_trust_strip' => 'yes' ],
			]
		);

		$this->add_control(
			'trust_item_2',
			[
				'label'     => esc_html__( 'Badge 2', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Instant Confirmation', 'zamzam-hotel-booking' ),
				'condition' => [ 'show_trust_strip' => 'yes' ],
			]
		);

		$this->add_control(
			'trust_item_3',
			[
				'label'     => esc_html__( 'Badge 3', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Secure Booking', 'zamzam-hotel-booking' ),
				'condition' => [ 'show_trust_strip' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * STYLE TAB
	 * ===================================================================== */

	/**
	 * 01. Container Box
	 */
	protected function register_style_container_controls() {
		$this->start_controls_section(
			'style_container',
			[
				'label' => esc_html__( '01. Container Box', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'box_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-bf-modern',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern',
			]
		);

		$this->add_responsive_control(
			'box_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-bf-modern' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'box_padding',
			[
				'label'      => esc_html__( 'Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-bf-modern' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Header & Subtitle
	 */
	protected function register_style_header_controls() {
		$this->start_controls_section(
			'style_header',
			[
				'label'     => esc_html__( '02. Header & Subtitle', 'zamzam-hotel-booking' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'icon_bg',
			[
				'label'     => esc_html__( 'Icon Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-icon' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .zamhb-bf-title',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Subtitle Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .zamhb-bf-subtitle',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 03. Form Fields & Labels
	 */
	protected function register_style_fields_controls() {
		$this->start_controls_section(
			'style_fields',
			[
				'label' => esc_html__( '03. Form Fields & Labels', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'label_color',
			[
				'label'     => esc_html__( 'Label Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .field-label, {{WRAPPER}} .zamhb-bf-modern label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .field-label',
			]
		);

		$this->add_control(
			'input_color',
			[
				'label'     => esc_html__( 'Input Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .form-control' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'input_bg',
			[
				'label'     => esc_html__( 'Input Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .form-control' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'input_border',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .form-control',
			]
		);

		$this->add_control(
			'input_focus_border',
			[
				'label'     => esc_html__( 'Focus Border Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .form-control:focus' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'input_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-bf-modern .form-control' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'input_padding',
			[
				'label'      => esc_html__( 'Padding', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-bf-modern .form-control' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 04. Quantity & Extra Services
	 */
	protected function register_style_controls_services() {
		$this->start_controls_section(
			'style_services',
			[
				'label' => esc_html__( '04. Quantity & Services', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'qty_btn_bg',
			[
				'label'     => esc_html__( '+/- Button Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .d-minus, {{WRAPPER}} .zamhb-bf-modern .d-plus' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'qty_btn_color',
			[
				'label'     => esc_html__( '+/- Button Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .d-minus, {{WRAPPER}} .zamhb-bf-modern .d-plus' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'service_bg',
			[
				'label'     => esc_html__( 'Service Card Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .service-item' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'service_border',
			[
				'label'     => esc_html__( 'Service Border Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .service-item' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'price_color',
			[
				'label'     => esc_html__( 'Price Highlight Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .price' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 05. Submit Button
	 */
	protected function register_style_button_controls() {
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( '05. Submit Button', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn',
			]
		);

		$this->start_controls_tabs( 'bf_btn_tabs' );

		$this->start_controls_tab(
			'bf_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'btn_border',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'bf_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn:hover',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow_hover',
				'selector' => '{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn:hover',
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
					'{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-bf-modern .zamhb-form-submit-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 06. Trust Strip
	 */
	protected function register_style_trust_controls() {
		$this->start_controls_section(
			'style_trust',
			[
				'label'     => esc_html__( '06. Trust Strip', 'zamzam-hotel-booking' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_trust_strip' => 'yes' ],
			]
		);

		$this->add_control(
			'trust_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-trust-item' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'trust_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-bf-trust-item i' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'trust_typography',
				'selector' => '{{WRAPPER}} .zamhb-bf-trust-item',
			]
		);

		$this->end_controls_section();
	}

	/* =====================================================================
	 * HELPERS & RENDER
	 * ===================================================================== */

	/**
	 * Resolve default accommodation ID when "Default" is selected.
	 *
	 * @return int
	 */
	protected function zamhb_default_accomodation_id() {
		if ( is_singular( 'zamhb_accomodation' ) ) {
			return (int) get_the_ID();
		}

		$rooms = get_posts(
			[
				'post_type'        => 'zamhb_accomodation',
				'post_status'      => 'publish',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'orderby'          => 'date',
				'order'            => 'ASC',
				'suppress_filters' => false,
			]
		);

		return ! empty( $rooms ) ? (int) $rooms[0] : 0;
	}

	/**
	 * Render widget markup.
	 */
	protected function render() {
		$settings    = $this->get_settings_for_display();
		$card_design = in_array( $settings['card_design'] ?? 'card', [ 'card', 'minimal', 'luxury' ], true ) ? $settings['card_design'] : 'card';
		$form_style  = ! empty( $settings['form_style'] ) ? $settings['form_style'] : 'style-one';
		$show_header = ( $settings['show_header'] ?? 'yes' ) === 'yes';
		$show_trust  = ( $settings['show_trust_strip'] ?? 'yes' ) === 'yes';
		$title_tag   = in_array( $settings['title_tag'] ?? 'h3', [ 'h2', 'h3', 'h4', 'div' ], true ) ? $settings['title_tag'] : 'h3';

		$accomodation_id = ! empty( $settings['accomodation_id'] )
			? (int) $settings['accomodation_id']
			: $this->zamhb_default_accomodation_id();

		ZAMHB_Helper::zamhb_set_accomodation_localize( $accomodation_id );

		if ( empty( $accomodation_id ) ) {
			$in_editor = class_exists( '\Elementor\Plugin' )
				&& ( \Elementor\Plugin::$instance->editor->is_edit_mode()
					|| \Elementor\Plugin::$instance->preview->is_preview_mode() );

			if ( $in_editor ) {
				echo '<div class="zamhb-grid-empty"><p>' . esc_html__( 'No published accommodation found. Publish one, or select a room in the widget settings.', 'zamzam-hotel-booking' ) . '</p></div>';
			}
			return;
		}

		$trust_items = array_filter(
			[
				$settings['trust_item_1'] ?? '',
				$settings['trust_item_2'] ?? '',
				$settings['trust_item_3'] ?? '',
			],
			static function ( $val ) {
				return '' !== trim( (string) $val );
			}
		);

		$wrapper_classes = 'zamhb-widget-shell zamhb-widget-booking zamhb-widget-booking--' . $form_style . ' zamhb-bf-modern zamhb-bf-style-' . $card_design;
		?>
		<div class="<?php echo esc_attr( $wrapper_classes ); ?>">
			<?php if ( $show_header ) : ?>
				<div class="zamhb-bf-header">
					<?php if ( ! empty( $settings['header_icon']['value'] ) ) : ?>
						<span class="zamhb-bf-icon" aria-hidden="true">
							<?php Icons_Manager::render_icon( $settings['header_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						</span>
					<?php endif; ?>
					<div class="zamhb-bf-heading-text">
						<?php if ( ! empty( $settings['custom_title'] ) ) : ?>
							<<?php echo esc_attr( $title_tag ); ?> class="zamhb-bf-title">
								<?php echo esc_html( $settings['custom_title'] ); ?>
							</<?php echo esc_attr( $title_tag ); ?>>
						<?php endif; ?>
						<?php if ( ! empty( $settings['custom_subtitle'] ) ) : ?>
							<p class="zamhb-bf-subtitle"><?php echo esc_html( $settings['custom_subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="zamhb-bf-body">
				<?php echo do_shortcode( '[zamhb_booking_form accomodation_id=' . absint( $accomodation_id ) . ' style="' . esc_attr( $form_style ) . '"]' ); ?>
			</div>

			<?php if ( $show_trust && ! empty( $trust_items ) ) : ?>
				<div class="zamhb-bf-trust">
					<?php foreach ( $trust_items as $item ) : ?>
						<span class="zamhb-bf-trust-item">
							<i class="fas fa-check-circle" aria-hidden="true"></i>
							<span><?php echo esc_html( $item ); ?></span>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
