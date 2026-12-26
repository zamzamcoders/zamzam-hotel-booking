<?php
namespace Zamhb\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class Zamhb_Admin_Settings {

	/**
	 * Register admin settings menu and hooks.
	 *
	 * @since 1.0.0
	 */
	public static function register() {
		add_action( 'admin_menu', __CLASS__ . '::zamhb_custom_submenu_page' );
		add_action( 'init', __CLASS__ . '::register_string_translations' );
	}

	/**
	 * Add custom admin submenu pages.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_custom_submenu_page() {
		// Ensure helper functions are available
		if ( ! class_exists( \Zamhb\Admin\Helpers\Zamhb_Admin_Helpers::class ) ) {
			require_once dirname( __DIR__ ) . '/helpers.php';
		}

		$parent = 'edit.php?post_type=zamhb_accomodation';

		// The booking, payment, service, session and coupon post types already
		// register themselves under $parent via `show_in_menu`, so only add the
		// custom admin screens here to avoid duplicate entries.
		$submenus = array(
			array(
				'parent'   => $parent,
				'page'     => __( 'Booking Calendar', 'zamzam-hotel-booking' ),
				'menu'     => __( 'Booking Calendar', 'zamzam-hotel-booking' ),
				'cap'      => 'manage_options',
				'slug'     => 'zamhb_bookings_calendar',
				'callback' => array( \Zamhb\Admin\Helpers\Zamhb_Admin_Helpers::class, 'zamhb_booking_details_calendar_callback' ),
			),
			array(
				'parent'   => $parent,
				'page'     => __( 'Booking Rules', 'zamzam-hotel-booking' ),
				'menu'     => __( 'Booking Rules', 'zamzam-hotel-booking' ),
				'cap'      => 'manage_options',
				'slug'     => 'edit.php?post_type=zamhb_accomodation&page=zamhb-settings#tab=booking-rules',
				'callback' => '',
			),
			// Hidden page.
			array(
				'parent'   => 'admin.php',
				'page'     => __( 'View Booking Data', 'zamzam-hotel-booking' ),
				'menu'     => __( 'View Booking Data', 'zamzam-hotel-booking' ),
				'cap'      => 'edit_posts',
				'slug'     => 'view_booking_data',
				'callback' => array( __CLASS__, 'zamhb_get_booking_data_tables' ),
			),
		);

		foreach ( $submenus as $submenu ) {
			add_submenu_page(
				$submenu['parent'],
				$submenu['page'],
				$submenu['menu'],
				$submenu['cap'],
				$submenu['slug'],
				$submenu['callback']
			);
		}
	}

	/**
	 * Resolve a settings string, run it through the active translation plugin
	 * and expose the result to filters.
	 *
	 * @param string $option_key Text the caller already resolved from settings.
	 * @param string $option_name Option the value came from.
	 * @param array|string $context Context array, or just the settings key as a string.
	 * @return string
	 * @since 1.0.0
	 */
	public static function zamhb_get_translated_string( $option_key, $option_name = 'zamhb_settings', $context = array() ) {
		if ( empty( $option_key ) || empty( $option_name ) ) {
			return '';
		}

		if ( ! is_array( $context ) ) {
			$context = array( 'key' => (string) $context );
		}

		$context = wp_parse_args( $context, array(
			'key'             => '',
			'accomodation_id' => 0,
			'form'            => '',
		) );

		$key      = $context['key'];
		$settings = get_option( $option_name );

		$default_text = ( is_array( $settings ) && isset( $settings[ $option_key ] ) && ! empty( $settings[ $option_key ] ) )
			? $settings[ $option_key ]
			: $option_key;

		$default_text = apply_filters( 'zamhb_label_raw', $default_text, $key, $context );

		$output = $default_text;

		$output = apply_filters( 'zamhb_translated_string', $output, $option_key, $option_name, $context );

		if ( ! empty( $key ) ) {
			$output = apply_filters( 'zamhb_label', $output, $key, $context );
			$output = apply_filters( "zamhb_label_{$key}", $output, $context );
		}

		return $output;
	}

	/**
	 * Wrapper for form templates that forwards the settings key and context to filters.
	 *
	 * @param string $text Text already resolved from settings.
	 * @param string $key Settings key, e.g. 'string_adult'.
	 * @param array $context Extra context — 'accomodation_id', 'form'.
	 * @return string
	 * @since 1.0.0
	 */
	public static function zamhb_get_form_label( $text, $key, $context = array() ) {
		$context        = is_array( $context ) ? $context : array();
		$context['key'] = $key;

		return self::zamhb_get_translated_string( $text, 'zamhb_settings', $context );
	}

	/**
	 * Register strings for translation with Polylang or WPML.
	 *
	 * @param array $fields Fields to register.
	 * @param string $option_name Option name.
	 * @since 1.0.0
	 */
	public static function zamhb_register_string_translations( $fields = array(), $option_name = 'zamhb_settings' ) {
		// Translation functionality removed as requested.
	}

	/**
	 * Hook into init to register string translations on plugin activation.
	 *
	 * @since 1.0.0
	 */
	public static function register_string_translations() {
		// Translation functionality removed as requested.
	}

	/**
	 * Get booking data tables callback.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_get_booking_data_tables() {
		echo '<div class="wrap"><h1>' . esc_html__( 'View Booking Data', 'zamzam-hotel-booking' ) . '</h1></div>';
	}
}
