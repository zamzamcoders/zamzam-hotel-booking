<?php
/**
 * Elementor Availability Calendar Widget.
 *
 * Modern, structured wrapper around Zamzam Hotel Booking's availability
 * calendar with serialized Elementor controls, customizable header,
 * visual availability legend, and full calendar cell styling.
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
 * Zamhb_Availability_Calendar_Widget
 */
class Zamhb_Availability_Calendar_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug (kept consistent with existing registrations).
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zamhb_availability_calendar';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Availability Calendar', 'zamzam-hotel-booking' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-calendar';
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
		return [ 'hotel', 'availability', 'calendar', 'booking', 'dates', 'zamzam' ];
	}

	/**
	 * Fetch published accommodation options for the room selector.
	 *
	 * @return array
	 */
	protected function get_accommodation_options() {
		$options = [ '' => esc_html__( '— Select an Accommodation —', 'zamzam-hotel-booking' ) ];

		$posts = get_posts(
			[
				'post_type'      => 'zamhb_accomodation',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			]
		);

		if ( ! empty( $posts ) && is_array( $posts ) ) {
			foreach ( $posts as $post ) {
				$options[ $post->ID ] = $post->post_title;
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
		$this->register_content_header_legend_controls();
		$this->register_content_notice_controls();

		// Style Tab.
		$this->register_style_container_controls();
		$this->register_style_header_controls();
		$this->register_style_calendar_controls();
		$this->register_style_legend_controls();
		$this->register_style_notice_controls();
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
			'calendar_style',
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
			'room_source',
			[
				'label'     => esc_html__( 'Accommodation Source', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'current',
				'separator' => 'before',
				'options'   => [
					'current'  => esc_html__( 'Current Room (Auto Detect)', 'zamzam-hotel-booking' ),
					'specific' => esc_html__( 'Select Specific Room', 'zamzam-hotel-booking' ),
				],
			]
		);

		$this->add_control(
			'specific_room_id',
			[
				'label'       => esc_html__( 'Select Accommodation', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => $this->get_accommodation_options(),
				'default'     => '',
				'label_block' => true,
				'condition'   => [
					'room_source' => 'specific',
				],
			]
		);

		$this->add_responsive_control(
			'max_width',
			[
				'label'      => esc_html__( 'Max Width', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 320, 'max' => 1400 ],
					'%'  => [ 'min' => 30, 'max' => 100 ],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-cal-modern' => 'max-width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-cal-modern' => 'margin: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Header & Legend
	 */
	protected function register_content_header_legend_controls() {
		$this->start_controls_section(
			'section_header_legend',
			[
				'label' => esc_html__( '02. Header & Legend', 'zamzam-hotel-booking' ),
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
					'value'   => 'far fa-calendar-alt',
					'library' => 'fa-regular',
				],
				'condition' => [
					'show_header' => 'yes',
				],
			]
		);

		$this->add_control(
			'custom_title',
			[
				'label'       => esc_html__( 'Title', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Availability Calendar', 'zamzam-hotel-booking' ),
				'label_block' => true,
				'condition'   => [
					'show_header' => 'yes',
				],
			]
		);

		$this->add_control(
			'custom_subtitle',
			[
				'label'       => esc_html__( 'Subtitle', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Live room availability — pick your check-in and check-out dates.', 'zamzam-hotel-booking' ),
				'label_block' => true,
				'condition'   => [
					'show_header' => 'yes',
				],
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
				'condition' => [
					'show_header' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_plugin_title',
			[
				'label'        => esc_html__( 'Show Default Plugin Title', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'description'  => esc_html__( 'Keep hidden when using the custom header above.', 'zamzam-hotel-booking' ),
			]
		);

		$this->add_control(
			'heading_legend',
			[
				'label'     => esc_html__( 'Availability Legend', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'show_legend',
			[
				'label'        => esc_html__( 'Show Legend Bar', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			]
		);

		$this->add_control(
			'legend_available_label',
			[
				'label'     => esc_html__( 'Available Label', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Available', 'zamzam-hotel-booking' ),
				'condition' => [ 'show_legend' => 'yes' ],
			]
		);

		$this->add_control(
			'legend_selected_label',
			[
				'label'     => esc_html__( 'Selected Label', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Selected', 'zamzam-hotel-booking' ),
				'condition' => [ 'show_legend' => 'yes' ],
			]
		);

		$this->add_control(
			'legend_booked_label',
			[
				'label'     => esc_html__( 'Unavailable Label', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Booked / Unavailable', 'zamzam-hotel-booking' ),
				'condition' => [ 'show_legend' => 'yes' ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 03. Helper Notice
	 */
	protected function register_content_notice_controls() {
		$this->start_controls_section(
			'section_notice',
			[
				'label' => esc_html__( '03. Footer Note', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_footer_note',
			[
				'label'        => esc_html__( 'Show Footer Note', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'footer_note_text',
			[
				'label'       => esc_html__( 'Note Text', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'Prices and availability update in real time based on selected dates.', 'zamzam-hotel-booking' ),
				'condition'   => [ 'show_footer_note' => 'yes' ],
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
				'selector' => '{{WRAPPER}} .zamhb-cal-modern',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .zamhb-cal-modern',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .zamhb-cal-modern',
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
					'{{WRAPPER}} .zamhb-cal-modern' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-cal-modern' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-cal-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'icon_bg',
			[
				'label'     => esc_html__( 'Icon Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-icon' => 'background-color: {{VALUE}};',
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
					'{{WRAPPER}} .zamhb-cal-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .zamhb-cal-title',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Subtitle Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .zamhb-cal-subtitle',
			]
		);

		$this->add_control(
			'header_divider_color',
			[
				'label'     => esc_html__( 'Divider Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-header' => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 03. Calendar Table
	 */
	protected function register_style_calendar_controls() {
		$this->start_controls_section(
			'style_calendar',
			[
				'label' => esc_html__( '03. Calendar Table', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'cal_month_color',
			[
				'label'     => esc_html__( 'Month Heading Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker th.month' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cal_weekday_color',
			[
				'label'     => esc_html__( 'Weekday Label Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker thead tr:last-child th' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cal_day_color',
			[
				'label'     => esc_html__( 'Day Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker td.available' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'cal_active_bg',
			[
				'label'     => esc_html__( 'Selected Day Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker td.active, {{WRAPPER}} .zamhb-cal-modern .daterangepicker td.active:hover' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'cal_active_color',
			[
				'label'     => esc_html__( 'Selected Day Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker td.active' => 'color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'cal_range_bg',
			[
				'label'     => esc_html__( 'In-Range Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker td.in-range' => 'background-color: {{VALUE}} !important;',
				],
			]
		);

		$this->add_control(
			'cal_disabled_color',
			[
				'label'     => esc_html__( 'Unavailable Day Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker td.disabled, {{WRAPPER}} .zamhb-cal-modern .daterangepicker td.off' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'cal_day_radius',
			[
				'label'      => esc_html__( 'Day Cell Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [ 'min' => 0, 'max' => 30 ],
					'%'  => [ 'min' => 0, 'max' => 50 ],
				],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-cal-modern .daterangepicker td' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 04. Availability Legend
	 */
	protected function register_style_legend_controls() {
		$this->start_controls_section(
			'style_legend',
			[
				'label'     => esc_html__( '04. Availability Legend', 'zamzam-hotel-booking' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_legend' => 'yes' ],
			]
		);

		$this->add_control(
			'legend_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-legend-item' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'legend_typography',
				'selector' => '{{WRAPPER}} .zamhb-cal-legend-item',
			]
		);

		$this->add_control(
			'dot_available_color',
			[
				'label'     => esc_html__( 'Available Dot Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-dot-available' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dot_selected_color',
			[
				'label'     => esc_html__( 'Selected Dot Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-dot-selected' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'dot_booked_color',
			[
				'label'     => esc_html__( 'Unavailable Dot Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-dot-booked' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'legend_gap',
			[
				'label'      => esc_html__( 'Item Gap', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 6, 'max' => 48 ] ],
				'separator'  => 'before',
				'selectors'  => [
					'{{WRAPPER}} .zamhb-cal-legend' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 05. Footer Note & Messages
	 */
	protected function register_style_notice_controls() {
		$this->start_controls_section(
			'style_notice',
			[
				'label' => esc_html__( '05. Footer Note & Messages', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'note_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-note' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'note_bg',
			[
				'label'     => esc_html__( 'Background Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-cal-note' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'note_typography',
				'selector' => '{{WRAPPER}} .zamhb-cal-note',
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

		$style              = in_array( $settings['calendar_style'] ?? 'card', [ 'card', 'minimal', 'luxury' ], true ) ? $settings['calendar_style'] : 'card';
		$show_header        = ( $settings['show_header'] ?? 'yes' ) === 'yes';
		$show_plugin_title  = ( $settings['show_plugin_title'] ?? 'no' ) === 'yes';
		$show_legend        = ( $settings['show_legend'] ?? 'yes' ) === 'yes';
		$show_footer_note   = ( $settings['show_footer_note'] ?? 'no' ) === 'yes' && ! empty( $settings['footer_note_text'] );
		$allowed_title_tags = [ 'h2', 'h3', 'h4', 'div' ];
		$title_tag          = in_array( $settings['title_tag'] ?? 'h3', $allowed_title_tags, true ) ? $settings['title_tag'] : 'h3';

		$accomodation_id = 0;
		if ( ( $settings['room_source'] ?? 'current' ) === 'specific' && ! empty( $settings['specific_room_id'] ) ) {
			$accomodation_id = (int) $settings['specific_room_id'];
		} else {
			$accomodation_id = (int) get_the_ID();
		}

		$wrapper_class = 'zamhb-widget-shell zamhb-widget-calendar zamhb-cal-modern zamhb-cal-style-' . $style;
		?>
		<div class="<?php echo esc_attr( $wrapper_class ); ?>">
			<?php if ( $show_header ) : ?>
				<div class="zamhb-cal-header">
					<?php if ( ! empty( $settings['header_icon']['value'] ) ) : ?>
						<span class="zamhb-cal-icon" aria-hidden="true">
							<?php Icons_Manager::render_icon( $settings['header_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						</span>
					<?php endif; ?>
					<div class="zamhb-cal-heading-text">
						<?php if ( ! empty( $settings['custom_title'] ) ) : ?>
							<<?php echo esc_attr( $title_tag ); ?> class="zamhb-cal-title">
								<?php echo esc_html( $settings['custom_title'] ); ?>
							</<?php echo esc_attr( $title_tag ); ?>>
						<?php endif; ?>
						<?php if ( ! empty( $settings['custom_subtitle'] ) ) : ?>
							<p class="zamhb-cal-subtitle"><?php echo esc_html( $settings['custom_subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="zamhb-cal-body">
				<?php
				if ( class_exists( 'ZAMHB_View' ) && method_exists( 'ZAMHB_View', 'zamhb_get_availability_calendar_html' ) ) {
					$view = new ZAMHB_View();
					$view->zamhb_get_availability_calendar_html( $accomodation_id, 'style-one', $show_plugin_title );
				} else {
					$shortcode_atts = $accomodation_id ? ' accomodation_id="' . $accomodation_id . '"' : '';
					echo do_shortcode( '[zamhb_availability_calendar' . $shortcode_atts . ']' );
				}
				?>
			</div>

			<?php if ( $show_legend ) : ?>
				<div class="zamhb-cal-legend" role="note" aria-label="<?php esc_attr_e( 'Calendar legend', 'zamzam-hotel-booking' ); ?>">
					<span class="zamhb-cal-legend-item">
						<span class="zamhb-cal-dot zamhb-dot-available" aria-hidden="true"></span>
						<?php echo esc_html( $settings['legend_available_label'] ?? esc_html__( 'Available', 'zamzam-hotel-booking' ) ); ?>
					</span>
					<span class="zamhb-cal-legend-item">
						<span class="zamhb-cal-dot zamhb-dot-selected" aria-hidden="true"></span>
						<?php echo esc_html( $settings['legend_selected_label'] ?? esc_html__( 'Selected', 'zamzam-hotel-booking' ) ); ?>
					</span>
					<span class="zamhb-cal-legend-item">
						<span class="zamhb-cal-dot zamhb-dot-booked" aria-hidden="true"></span>
						<?php echo esc_html( $settings['legend_booked_label'] ?? esc_html__( 'Booked / Unavailable', 'zamzam-hotel-booking' ) ); ?>
					</span>
				</div>
			<?php endif; ?>

			<?php if ( $show_footer_note ) : ?>
				<p class="zamhb-cal-note">
					<i class="fas fa-info-circle" aria-hidden="true"></i>
					<span><?php echo esc_html( $settings['footer_note_text'] ); ?></span>
				</p>
			<?php endif; ?>
		</div>
		<?php
	}
}
