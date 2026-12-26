<?php
/**
 * Elementor Hotel Booking Search Form Widget.
 *
 * Modern, responsive search bar with serialized Elementor controls,
 * three layouts (Horizontal Bar, Floating Glass, Vertical Card),
 * optional header, and full field/button styling.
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
 * Zamhb_Search_Widget
 */
class Zamhb_Search_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zamhb_search';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Booking Search Form', 'zamzam-hotel-booking' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-search';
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
		return [ 'hotel', 'search', 'availability', 'check-in', 'booking', 'zamzam' ];
	}

	/**
	 * Register widget controls — serialized part by part.
	 */
	protected function register_controls() {
		// Content Tab.
		$this->register_content_layout_controls();
		$this->register_content_header_controls();

		// Style Tab.
		$this->register_style_container_controls();
		$this->register_style_header_controls();
		$this->register_style_fields_controls();
		$this->register_style_button_controls();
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
			'search_style',
			[
				'label'       => esc_html__( 'Search Bar Design', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'horizontal',
				'label_block' => true,
				'options'     => [
					'horizontal' => esc_html__( 'Style 1 — Horizontal Modern Bar', 'zamzam-hotel-booking' ),
					'glass'      => esc_html__( 'Style 2 — Floating Glass Bar', 'zamzam-hotel-booking' ),
					'vertical'   => esc_html__( 'Style 3 — Compact Vertical Card', 'zamzam-hotel-booking' ),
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
					'{{WRAPPER}} .zamhb-sf-modern' => 'max-width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-sf-modern' => 'margin: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Header (Optional)
	 */
	protected function register_content_header_controls() {
		$this->start_controls_section(
			'section_header',
			[
				'label' => esc_html__( '02. Header (Optional)', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'show_header',
			[
				'label'        => esc_html__( 'Show Header', 'zamzam-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'zamzam-hotel-booking' ),
				'label_off'    => esc_html__( 'Hide', 'zamzam-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'header_icon',
			[
				'label'     => esc_html__( 'Icon', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-search',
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
				'default'     => esc_html__( 'Find Your Perfect Room', 'zamzam-hotel-booking' ),
				'label_block' => true,
				'condition'   => [ 'show_header' => 'yes' ],
			]
		);

		$this->add_control(
			'custom_subtitle',
			[
				'label'       => esc_html__( 'Subtitle', 'zamzam-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Check live availability and book directly.', 'zamzam-hotel-booking' ),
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
				'selector' => '{{WRAPPER}} .zamhb-sf-modern',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'box_border',
				'selector' => '{{WRAPPER}} .zamhb-sf-modern',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .zamhb-sf-modern',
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
					'{{WRAPPER}} .zamhb-sf-modern' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-sf-modern' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 02. Header
	 */
	protected function register_style_header_controls() {
		$this->start_controls_section(
			'style_header',
			[
				'label'     => esc_html__( '02. Header', 'zamzam-hotel-booking' ),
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
					'{{WRAPPER}} .zamhb-sf-icon' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__( 'Title Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .zamhb-sf-title',
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label'     => esc_html__( 'Subtitle Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .zamhb-sf-subtitle',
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
					'{{WRAPPER}} .zamhb-sf-modern label, {{WRAPPER}} .zamhb-sf-modern .field-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .zamhb-sf-modern label, {{WRAPPER}} .zamhb-sf-modern .field-label',
			]
		);

		$this->add_control(
			'input_color',
			[
				'label'     => esc_html__( 'Input Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-modern .form-control, {{WRAPPER}} .zamhb-sf-modern input, {{WRAPPER}} .zamhb-sf-modern select' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'input_bg',
			[
				'label'     => esc_html__( 'Input Background', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-modern .form-control, {{WRAPPER}} .zamhb-sf-modern input:not([type="submit"]):not([type="button"]), {{WRAPPER}} .zamhb-sf-modern select' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'input_border',
				'selector' => '{{WRAPPER}} .zamhb-sf-modern .form-control, {{WRAPPER}} .zamhb-sf-modern input:not([type="submit"]):not([type="button"]), {{WRAPPER}} .zamhb-sf-modern select',
			]
		);

		$this->add_control(
			'input_focus_border',
			[
				'label'     => esc_html__( 'Focus Border Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-modern .form-control:focus, {{WRAPPER}} .zamhb-sf-modern input:focus, {{WRAPPER}} .zamhb-sf-modern select:focus' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'input_radius',
			[
				'label'      => esc_html__( 'Input Border Radius', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-sf-modern .form-control, {{WRAPPER}} .zamhb-sf-modern input:not([type="submit"]):not([type="button"]), {{WRAPPER}} .zamhb-sf-modern select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'field_gap',
			[
				'label'      => esc_html__( 'Field Gap', 'zamzam-hotel-booking' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'selectors'  => [
					'{{WRAPPER}} .zamhb-sf-modern form' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * 04. Submit Button
	 */
	protected function register_style_button_controls() {
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( '04. Submit Button', 'zamzam-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .zamhb-sf-modern button[type="submit"], {{WRAPPER}} .zamhb-sf-modern input[type="submit"], {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn',
			]
		);

		$this->start_controls_tabs( 'sf_btn_tabs' );

		$this->start_controls_tab(
			'sf_btn_normal',
			[ 'label' => esc_html__( 'Normal', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'btn_color',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-modern button[type="submit"], {{WRAPPER}} .zamhb-sf-modern input[type="submit"], {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-sf-modern button[type="submit"], {{WRAPPER}} .zamhb-sf-modern input[type="submit"], {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'btn_border',
				'selector' => '{{WRAPPER}} .zamhb-sf-modern button[type="submit"], {{WRAPPER}} .zamhb-sf-modern input[type="submit"], {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'sf_btn_hover',
			[ 'label' => esc_html__( 'Hover', 'zamzam-hotel-booking' ) ]
		);

		$this->add_control(
			'btn_color_hover',
			[
				'label'     => esc_html__( 'Text Color', 'zamzam-hotel-booking' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .zamhb-sf-modern button[type="submit"]:hover, {{WRAPPER}} .zamhb-sf-modern input[type="submit"]:hover, {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'btn_bg_hover',
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .zamhb-sf-modern button[type="submit"]:hover, {{WRAPPER}} .zamhb-sf-modern input[type="submit"]:hover, {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn:hover',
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
					'{{WRAPPER}} .zamhb-sf-modern button[type="submit"], {{WRAPPER}} .zamhb-sf-modern input[type="submit"], {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .zamhb-sf-modern button[type="submit"], {{WRAPPER}} .zamhb-sf-modern input[type="submit"], {{WRAPPER}} .zamhb-sf-modern .zamhb-search-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		$settings    = $this->get_settings_for_display();
		$style       = in_array( $settings['search_style'] ?? 'horizontal', [ 'horizontal', 'glass', 'vertical' ], true ) ? $settings['search_style'] : 'horizontal';
		$show_header = ( $settings['show_header'] ?? 'no' ) === 'yes';
		$title_tag   = in_array( $settings['title_tag'] ?? 'h3', [ 'h2', 'h3', 'h4', 'div' ], true ) ? $settings['title_tag'] : 'h3';

		$wrapper_classes = 'zamhb-widget-shell zamhb-widget-search zamhb-sf-modern zamhb-sf-style-' . $style;
		?>
		<div class="<?php echo esc_attr( $wrapper_classes ); ?>">
			<?php if ( $show_header ) : ?>
				<div class="zamhb-sf-header">
					<?php if ( ! empty( $settings['header_icon']['value'] ) ) : ?>
						<span class="zamhb-sf-icon" aria-hidden="true">
							<?php Icons_Manager::render_icon( $settings['header_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						</span>
					<?php endif; ?>
					<div class="zamhb-sf-heading-text">
						<?php if ( ! empty( $settings['custom_title'] ) ) : ?>
							<<?php echo esc_attr( $title_tag ); ?> class="zamhb-sf-title">
								<?php echo esc_html( $settings['custom_title'] ); ?>
							</<?php echo esc_attr( $title_tag ); ?>>
						<?php endif; ?>
						<?php if ( ! empty( $settings['custom_subtitle'] ) ) : ?>
							<p class="zamhb-sf-subtitle"><?php echo esc_html( $settings['custom_subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="zamhb-sf-body">
				<?php echo do_shortcode( '[zamhb_search_form]' ); ?>
			</div>
		</div>
		<?php
	}
}
