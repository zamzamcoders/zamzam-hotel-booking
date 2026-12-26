<?php
namespace Zamhb\Public\Scripts;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

/**
 * Front-end assets namespace class.
 *
 * All functionality from the legacy procedural zamhb_public_scripts.php has been
 * refactored into this class under the Zamhb\Public\Scripts namespace.
 *
 * @since 3.0.0
 */
class Zamhb_Public_Scripts {

	/**
	 * Register the frontend assets callback.
	 *
	 * @since 3.0.0
	 */
	public static function register() {
		add_action( 'init', [ __CLASS__, 'init_priority_11' ], 11 );
		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'wp_enqueue_scripts_hook' ], 999 );
		add_filter( 'do_shortcode_tag', [ __CLASS__, 'enqueue_assets_for_shortcode' ], 10, 2 );
		add_filter( 'render_block', [ __CLASS__, 'enqueue_assets_for_block' ], 10, 2 );
		add_action( 'elementor/frontend/widget/before_render', [ __CLASS__, 'enqueue_assets_for_elementor_widget' ] );
	}

	/**
	 * Init on priority 11 so hooks added here run after the default init priority 5.
	 *
	 * @since 3.0.0
	 */
	public static function init_priority_11() {
		if ( did_action( 'init' ) ) {
			zamhb_register_frontend_assets();
		} else {
			add_action( 'init', 'zamhb_register_frontend_assets', 5 );
		}
	}

	/**
	 * Enqueue scripts and styles.
	 *
	 * @since 3.0.0
	 */
	public static function wp_enqueue_scripts_hook() {
		zamhb_enqueue_frontend_assets();
	}

	/**
	 * Whether the current page needs frontend assets.
	 *
	 * @return bool
	 * @since 3.0.0
	 */
	public static function page_needs_frontend_assets() {
		$force = apply_filters( 'zamhb_load_frontend_assets', null );
		if ( null !== $force ) {
			return (bool) $force;
		}

		
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Elementor preview flag; presence only, no form data is processed.
		if ( isset( $_GET['elementor-preview'] ) || ( function_exists( 'bricks_is_builder' ) && bricks_is_builder() ) ) {
			return true;
		}

		if ( is_singular( 'zamhb_accomodation' ) || is_post_type_archive( 'zamhb_accomodation' ) || is_tax( get_object_taxonomies( 'zamhb_accomodation' ) ) ) {
			return true;
		}

		
		if ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) ) {
			return true;
		}

		if ( ! is_singular() ) {
			return zamhb_elementor_locations_use_plugin();
		}

		$post_id = get_queried_object_id();

		
		$settings = get_option( 'zamhb_settings', array() );
		$pages    = array_filter( array_map( 'absint', array(
			$settings['archive-page'] ?? 0,
			$settings['search-result-page'] ?? 0,
			$settings['account-page'] ?? 0,
		) ) );
		if ( $pages && in_array( (int) Zamhb_Helper::get_main_post_id_for_translated( $post_id ), $pages, true ) ) {
			return true;
		}

		if ( zamhb_content_uses_plugin( $post_id ) ) {
			return true;
		}

		return zamhb_elementor_locations_use_plugin();
	}

	/**
	 * Whether a post's content, Elementor data or Bricks data contains one of
	 * our shortcodes, blocks or widgets (all are prefixed "zamhb" / "zamhb/").
	 *
	 * @param int $post_id
	 * @return bool
	 * @since 3.0.0
	 */
	public static function content_uses_plugin( $post_id ) {
		$content = (string) get_post_field( 'post_content', $post_id );
		if ( false !== strpos( $content, '[zamhb_' ) || false !== strpos( $content, '<!-- wp:zamhb/' ) ) {
			return true;
		}

		$elementor = get_post_meta( $post_id, '_elementor_data', true );
		if ( is_string( $elementor ) && false !== strpos( $elementor, '"widgetType":"zamhb' ) ) {
			return true;
		}

		foreach ( array( '_bricks_page_content_2', '_bricks_page_header_2', '_bricks_page_footer_2' ) as $bricks_key ) {
			$bricks = get_post_meta( $post_id, $bricks_key, true );
			if ( ! empty( $bricks ) && false !== strpos( maybe_serialize( $bricks ), 'zamhb' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Elementor Pro theme-builder header/footer check.
	 *
	 * @return bool
	 * @since 3.0.0
	 */
	public static function elementor_locations_use_plugin() {
		if ( ! class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
			return false;
		}
		try {
			$conditions = \ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager();
			foreach ( array( 'header', 'footer' ) as $location ) {
				foreach ( (array) $conditions->get_documents_for_location( $location ) as $document_id => $document ) {
					if ( self::content_uses_plugin( (int) $document_id ) ) {
						return true;
					}
				}
			}
		} catch ( \Throwable $e ) {
			return false;
		}
		return false;
	}

	/**
	 * Enqueue assets for shortcode.
	 *
	 * @param string $output Content output.
	 * @param string $tag    Shortcode tag.
	 * @return string
	 * @since 3.0.0
	 */
	public static function enqueue_assets_for_shortcode( $output, $tag ) {
		if ( 0 === strpos( (string) $tag, 'zamhb_' ) ) {
			zamhb_enqueue_frontend_assets();
		}
		return $output;
	}

	/**
	 * Enqueue assets for block.
	 *
	 * @param string $block_content Block content.
	 * @param array  $block       Block data.
	 * @return string
	 * @since 3.0.0
	 */
	public static function enqueue_assets_for_block( $block_content, $block ) {
		if ( ! empty( $block['blockName'] ) && 0 === strpos( $block['blockName'], 'zamhb/' ) ) {
			zamhb_enqueue_frontend_assets();
		}
		return $block_content;
	}

	/**
	 * Enqueue assets for Elementor widget.
	 *
	 * @param object $widget Widget instance.
	 * @since 3.0.0
	 */
	public static function enqueue_assets_for_elementor_widget( $widget ) {
		if ( is_object( $widget ) && method_exists( $widget, 'get_name' ) && 0 === strpos( (string) $widget->get_name(), 'zamhb' ) ) {
			zamhb_enqueue_frontend_assets();
		}
	}

	/**
	 * Front-end styles, on every front-end page.
	 *
	 * @since 3.0.0
	 */
	public static function enqueue_frontend_styles() {
		if ( is_admin() ) {
			return;
		}
		wp_enqueue_style( 'dashicons' );
		wp_enqueue_style( 'zamhb-daterangepicker-style' );
		wp_enqueue_style( 'zamhb-style' );
		wp_enqueue_style( 'zamhb-widgets-style' );
		wp_enqueue_style( 'zamhb-widget-styles' );
		wp_enqueue_style( 'zamhb-fontawesome-style' );
		wp_enqueue_style( 'swiper' );
	}

	/**
	 * Enqueue the front-end assets and their script data. Safe to call more
	 * than once and from inside a render callback.
	 *
	 * @since 3.0.0
	 */
	public static function enqueue_frontend_assets() {
		static $done = false;
		if ( $done || is_admin() ) {
			return;
		}
		$done = true;

		if ( ! wp_script_is( 'zamhb-booking-script', 'registered' ) ) {
			zamhb_register_frontend_assets();
		}

		zamhb_enqueue_frontend_styles();
		wp_enqueue_script( 'jquery' );
		wp_enqueue_script( 'moment' );
		wp_enqueue_script( 'zamhb-date-range-picker-js' );
		wp_enqueue_script( 'zamhb-swiper' );
		wp_enqueue_script( 'zamhb-swiper-init' );
		wp_enqueue_script( 'zamhb-public-script' );
		wp_enqueue_script( 'zamhb-booking-script' );

		
		$locale = get_locale();
		$zamhb_settings = get_option('zamhb_settings');
		$apply_text_default = isset($zamhb_settings['string_apply']) && !empty($zamhb_settings['string_apply']) ? $zamhb_settings['string_apply'] : '';
		$cancel_text_default = isset($zamhb_settings['string_cancel']) && !empty($zamhb_settings['string_cancel']) ? $zamhb_settings['string_cancel'] : '';

		ZAMHB_Helper::zamhb_set_accomodation_localize( is_singular() ? get_queried_object_id() : null );

		
		$zamhb_notice_msg = ! empty( $zamhb_settings['cart-blocking-notice-msg'] )
			? esc_html( $zamhb_settings['cart-blocking-notice-msg'] )
			: esc_html__( 'Your reservation is held for', 'zamzam-hotel-booking' );
		wp_localize_script( 'zamhb-booking-script', 'zamhb_cart_notice', [
			'enabled' => ! empty( $zamhb_settings['cart-blocking-switcher'] ) ? '1' : '0',
			'msg'     => $zamhb_notice_msg,
		] );

		wp_localize_script('zamhb-public-script', 'zamhb_rest', [
			'root'  => esc_url(rest_url()),
			'nonce' => wp_create_nonce('wp_rest')
		]);

		
		$zamhb_moment_format = ZAMHB_Helper::zamhb_date_format_to_moment( get_option( 'date_format', 'F j, Y' ) );

		$zamhb_tz = wp_timezone();

		$zamhb_months = array();
		for ( $m = 1; $m <= 12; $m++ ) {
			$zamhb_month_sample = new DateTime( sprintf( '2025-%02d-15 12:00:00', $m ), $zamhb_tz );
			$zamhb_months[] = wp_date( 'F', $zamhb_month_sample->getTimestamp() );
		}

		$zamhb_weekdays_short = array(); // Sunday-first to match moment.js weekdaysShort()
		$zamhb_weekday_sample = new DateTime( '2025-01-05 12:00:00', $zamhb_tz ); // a Sunday
		for ( $d = 0; $d < 7; $d++ ) {
			$zamhb_weekdays_short[] = wp_date( 'D', $zamhb_weekday_sample->getTimestamp() );
			$zamhb_weekday_sample->modify( '+1 day' );
		}

		
		$zamhb_months_short = array();
		for ( $m = 1; $m <= 12; $m++ ) {
			$zamhb_month_sample = new DateTime( sprintf( '2025-%02d-15 12:00:00', $m ), $zamhb_tz );
			$zamhb_months_short[] = wp_date( 'M', $zamhb_month_sample->getTimestamp() );
		}

		$translations = [
			'displayFormat'     => $zamhb_moment_format,
			'locale'            => str_replace( '_', '-', strtolower( $locale ) ),
			'months'            => $zamhb_months,
			'monthsShort'       => $zamhb_months_short,
			'weekdaysShort'     => $zamhb_weekdays_short,
			'applyLabel'        => !empty($apply_text_default) ? \Zamhb\Admin\Settings\Zamhb_Admin_Settings::zamhb_get_translated_string($apply_text_default) : __('Apply', 'zamzam-hotel-booking'),
			'cancelLabel'       => !empty($cancel_text_default) ? \Zamhb\Admin\Settings\Zamhb_Admin_Settings::zamhb_get_translated_string($cancel_text_default) : __('Cancel', 'zamzam-hotel-booking'),
			'BookedTooltip'       => __('Already Booked!', 'zamzam-hotel-booking'),
			'holidayTooltip'       => __('This is Holiday!', 'zamzam-hotel-booking'),
			'fromLabel'         => __('From', 'zamzam-hotel-booking'),
			'toLabel'           => __('To', 'zamzam-hotel-booking'),
			'customRangeLabel'  => __('Custom Range', 'zamzam-hotel-booking'),
			'weekLabel'         => __('W', 'zamzam-hotel-booking'),
			'firstDay'          => get_option('start_of_week'), 
			'currentLocale'     => $locale, 
		];

		
		wp_localize_script('zamhb-date-range-picker-js', 'zamhb_daterangepicker_i18n', $translations);
	}

	/**
	 * Hand a slider's Swiper options to public/assets/js/swiper-init.js through a hidden
	 * data attribute, so widgets do not need an inline <script> of their own.
	 *
	 * @param string $selector CSS selector of the .swiper element to start.
	 * @param array  $options  Swiper options.
	 * @since 3.0.0
	 */
	public static function print_swiper_config( $selector, $options ) {
		if ( ! wp_script_is( 'zamhb-swiper-init', 'registered' ) ) {
			zamhb_register_frontend_assets();
		}
		wp_enqueue_script( 'zamhb-swiper-init' );

		printf(
			'<div class="zamhb-swiper-config" hidden data-zamhb-swiper="%s"></div>',
			esc_attr( wp_json_encode( array( 'selector' => $selector, 'options' => $options ) ) )
		);
	}
}