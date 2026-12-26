<?php
namespace Zamhb\Admin\Shortcodes;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

use Zamhb\Public\Classes\Zamhb_Frontend_View as FrontendView;

class Zamhb_Admin_Shortcodes {

	/**
	 * Register all admin shortcodes.
	 *
	 * @since 1.0.0
	 */
	public static function register() {
		add_shortcode( 'zamhb_search_form', __CLASS__ . '::zamhb_search_form_shortcode' );
		add_shortcode( 'zamhb_accomodation_grid', __CLASS__ . '::zamhb_accomodation_grid_shortcode' );
		add_shortcode( 'zamhb_accomodation_search_result', __CLASS__ . '::zamhb_accomodation_search_result_shortcode' );
		add_shortcode( 'zamhb_accomodation_info', __CLASS__ . '::zamhb_accomodation_info_shortcode' );
		add_shortcode( 'zamhb_booking_form', __CLASS__ . '::zamhb_booking_form_shortcode' );
		add_shortcode( 'zamhb_availability_calendar', __CLASS__ . '::zamhb_availability_calendar_shortcode' );
		add_shortcode( 'zamhb_related_accomodations', __CLASS__ . '::zamhb_related_accomodations_shortcode' );
		add_shortcode( 'zamhb_daywise_pricing_table', __CLASS__ . '::zamhb_daywise_pricing_table_shortcode' );
		add_shortcode( 'zamhb_check_in_out_times', __CLASS__ . '::zamhb_check_in_out_times_shortcode' );
	}

	/**
	 * Accommodation search form shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_search_form_shortcode() {
		if ( class_exists( FrontendView::class ) ) {
			ob_start();
			include ZAMHB_PATH . 'public/templates/zamzam-hotel-booking-search.php';
			return ob_get_clean();
		}

		return __( 'ZAMHB_View class not found.', 'zamzam-hotel-booking' );
	}

	/**
	 * Accommodation grid shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_accomodation_grid_shortcode() {
		if ( class_exists( FrontendView::class ) ) {
			ob_start();
			include ZAMHB_PATH . 'public/templates/zamzam-hotel-booking-archive.php';
			return ob_get_clean();
		}

		return '';
	}

	/**
	 * Accommodation search result shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_accomodation_search_result_shortcode() {
		if ( class_exists( FrontendView::class ) ) {
			ob_start();
			include ZAMHB_PATH . 'public/templates/template-parts/zamhb-search-results.php';
			return ob_get_clean();
		}

		return '';
	}

	/**
	 * Accommodation info shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_accomodation_info_shortcode() {
		$accomodation_id = get_the_ID();
		$zamhb_accomodation_metaboxes = get_post_meta( $accomodation_id, 'zamhb_accomodation_metaboxes', true );
		$output          = '<div class="basic-information-list">';

		if ( ! empty( $zamhb_accomodation_metaboxes['accomodation_info_group'] ) ) {
			foreach ( $zamhb_accomodation_metaboxes['accomodation_info_group'] as $group ) {
				$icon  = ! empty( $group['info_icon'] ) ? '<i class="info-icon ' . esc_html( $group['info_icon'] ) . '"></i>' : '';
				$img   = ! empty( $group['info_icon_img']['url'] ) ? '<img src="' . esc_url( $group['info_icon_img']['url'] ) . '" class="info-icon"> ' : '';
				$title = esc_html( $group['info_title'] );
				$output .= "<p class='info'>{$icon}{$img}<span class='info-title'>{$title}</span></p>";
			}
		}

		return $output . '</div>';
	}

	/**
	 * Booking form shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_booking_form_shortcode( $atts ) {
		$defaults = array(
			'accomodation_id' => '',
			'style'           => 'style-one',
		);

		$atts = shortcode_atts( $defaults, $atts );

		$view = new FrontendView();

		return $view->zamhb_get_booking_form_html( $atts['accomodation_id'], $atts['style'] );
	}

	/**
	 * Availability calendar shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_availability_calendar_shortcode( $atts ) {
		$defaults = array(
			'accomodation_id' => get_the_ID(),
			'style'           => 'style-one',
		);

		$atts = shortcode_atts( $defaults, $atts );

		$view = new FrontendView();

		return $view->zamhb_get_availability_calendar_html( $atts['accomodation_id'], $atts['style'] );
	}

	/**
	 * Related accommodations shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_related_accomodations_shortcode() {
		if ( is_singular( 'zamhb_accomodation' ) ) {
			ob_start();
			require ZAMHB_PATH . 'public/templates/template-parts/related-room-slider.php';
			return ob_get_clean();
		}
	}

	/**
	 * Daywise pricing table shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_daywise_pricing_table_shortcode( $atts ) {
		$defaults = array(
			'accomodation_id' => get_the_ID(),
			'show_title'      => false,
		);

		$atts = shortcode_atts( $defaults, $atts );

		$view = new FrontendView();
		ob_start();
		$view->zamhb_day_wise_pricing_table_html( $atts['accomodation_id'], $atts['show_title'] );
		$output = ob_get_clean();

		return $output;
	}

	/**
	 * Check in/out times shortcode.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_check_in_out_times_shortcode() {
		$view = new FrontendView();
		ob_start();
		$view->zamhb_get_zamhb_check_in_out_times_html();
		$output = ob_get_clean();

		return $output;
	}
}
