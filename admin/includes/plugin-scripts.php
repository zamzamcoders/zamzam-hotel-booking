<?php
namespace Zamhb\Admin\Scripts;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

use Zamhb\Admin\Classes\AdminView;
use Zamhb\Admin\Classes\ZAMHB_Helper as HotelHelper;

class Zamhb_Admin_Scripts {

	/**
	 * Register admin scripts and styles hooks.
	 *
	 * @since 1.0.0
	 */
	public static function register() {
		add_action( 'admin_enqueue_scripts', __CLASS__ . '::zamhb_admin_enqueue_scripts' );
	}

	/**
	 * Whether the current admin screen belongs to the plugin (or an add-on):
	 * its post types, or pages under its menu / with a zamhb- or
	 * zamzam-hotel-booking slug. Elsewhere the booking scripts were dead weight.
	 *
	 * Filter `zamhb_load_admin_assets` to load them on another screen.
	 *
	 * @param string $hook Admin page hook suffix.
	 * @return bool
	 * @since 1.0.0
	 */
	public static function zamhb_is_plugin_admin_screen( $hook ) {
		$is_plugin_screen = false;

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 0 === strpos( (string) $screen->post_type, 'zamhb_' ) ) {
			$is_plugin_screen = true;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only screen check.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( $page && preg_match( '/^(zamhb|ehb|zamzam-hotel-booking|zamhb)/', $page ) ) {
			$is_plugin_screen = true;
		}

		if ( false !== strpos( (string) $hook, 'zamhb' ) || false !== strpos( (string) $hook, 'zamzam-hotel-booking' ) ) {
			$is_plugin_screen = true;
		}

		return (bool) apply_filters( 'zamhb_load_admin_assets', $is_plugin_screen, $hook );
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @param string $hook Admin page hook suffix.
	 * @since 1.0.0
	 */
	public static function zamhb_admin_enqueue_scripts( $hook = '' ) {
		// Admin styles: every admin screen, as before. This hook only runs in
		// wp-admin, so none of it reaches the front end.
		wp_enqueue_style( 'zamhb-daterangepicker-style', ZAMHB_URL . 'public/assets/css/date-range-picker.css', array(), ZAMHB_VERSION );
		wp_enqueue_style( 'zamhb-admin-style', ZAMHB_URL . 'admin/assets/css/admin.min.css', array(), ZAMHB_VERSION );

		// Admin scripts: only on the plugin's own screens.
		if ( ! self::zamhb_is_plugin_admin_screen( $hook ) ) {
			return;
		}

		wp_enqueue_script( 'moment' );
		wp_enqueue_script( 'zamhb-date-range-picker-js', ZAMHB_URL . 'public/assets/js/date-range-picker.js', array( 'jquery' ), '3.1', true );
		wp_enqueue_script( 'zamhb-admin-script', ZAMHB_URL . 'admin/assets/js/admin.js', array( 'jquery' ), ZAMHB_VERSION, true );
		wp_enqueue_script( 'zamhb-admin-booking-script', ZAMHB_URL . 'public/assets/js/booking.js', array( 'jquery' ), ZAMHB_VERSION, true );

		$min_max_settings_global = [
			'calendar_start_date_buffer' => 0,
		];
		$min_max_settings = apply_filters( 'zamhb_min_max_global_settings_localize', $min_max_settings_global );
		$calendar_start_date_buffer = ! empty( $min_max_settings['calendar_start_date_buffer'] ) ? $min_max_settings['calendar_start_date_buffer'] : 0;

		$zamhb_admin_translations = [
			'billingEmailErr'      => __( 'Billing email not found!', 'zamzam-hotel-booking' ),
			'maximumTimeSlot'      => __( 'Allowed max time for this slot is', 'zamzam-hotel-booking' ),
			'minimumTimeSlot'      => __( 'Allowed min time for this slot is', 'zamzam-hotel-booking' ),
			'minNightsErrorMsg'    => __( 'Ops! This Reservation has been failed. Required Minimum', 'zamzam-hotel-booking' ),
			'maxNightsErrorMsg'    => __( 'Ops! This Reservation has been failed. Required Maximum', 'zamzam-hotel-booking' ),
			'minNightsErrorMsgAvCal' => __( 'Required Minimum Nights:', 'zamzam-hotel-booking' ),
			'maxNightsErrorMsgAvCal' => __( 'Required Maximum Nights:', 'zamzam-hotel-booking' ),
			'unavailableRangeErrorMsg' => __( 'Those dates are not available - the stay runs across a date that is already booked. Please choose another check-out date.', 'zamzam-hotel-booking' ),
		];

		$nonce_action = HotelHelper::generate_secure_nonce_action( 'zamhb_global_nonce_action' );
		wp_localize_script( 'zamhb-admin-script', 'zamhb_ajax',
			array(
				'ajaxurl'              => admin_url( 'admin-ajax.php' ),
				'is_admin'             => is_admin(),
				'nonce'                => wp_create_nonce( $nonce_action ),
				'pluginURL'            => ZAMHB_URL,
				'admin_translations'   => $zamhb_admin_translations,
				'calendar_start_date_buffer' => $calendar_start_date_buffer,
				// The booking metabox calendar books for the property, so it counts
				// days on the property's clock, not on the clock of whoever happens
				// to be at the desk. Same pair the front end gets.
				'siteTimezone'         => wp_timezone_string(),
				'siteToday'            => HotelHelper::zamhb_today(),
			)
		);

		wp_localize_script( 'zamhb-admin-script', 'zamhb_rest', [
			'root'     => esc_url( rest_url() ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
			'is_admin' => is_admin(),
		] );

		// Get WordPress current locale
		$locale       = get_locale();
		$zamhb_settings = get_option( 'zamhb_settings' );
		$apply_text_default = isset( $zamhb_settings['string_apply'] ) && ! empty( $zamhb_settings['string_apply'] ) ? $zamhb_settings['string_apply'] : '';
		$cancel_text_default = isset( $zamhb_settings['string_cancel'] ) && ! empty( $zamhb_settings['string_cancel'] ) ? $zamhb_settings['string_cancel'] : '';

		// Prepare translations dynamically based on current locale
		$calendar_translations = [
			'applyLabel'      => ! empty( $apply_text_default ) ? \Zamhb\Admin\Settings\Zamhb_Admin_Settings::zamhb_get_translated_string( $apply_text_default ) : __( 'Apply', 'zamzam-hotel-booking' ),
			'cancelLabel'     => ! empty( $cancel_text_default ) ? \Zamhb\Admin\Settings\Zamhb_Admin_Settings::zamhb_get_translated_string( $cancel_text_default ) : __( 'Cancel', 'zamzam-hotel-booking' ),
			'BookedTooltip'   => __( 'Already Booked!', 'zamzam-hotel-booking' ),
			'holidayTooltip'  => __( 'This is Holiday!', 'zamzam-hotel-booking' ),
			'fromLabel'       => __( 'From', 'zamzam-hotel-booking' ),
			'toLabel'         => __( 'To', 'zamzam-hotel-booking' ),
			'customRangeLabel' => __( 'Custom Range', 'zamzam-hotel-booking' ),
			'weekLabel'       => __( 'W', 'zamzam-hotel-booking' ),
			'firstDay'        => get_option( 'start_of_week' ), // Get WordPress's start of the week setting
			'currentLocale'   => $locale, // Pass current locale for debugging or further use
		];

		// Pass translations to JavaScript
		wp_localize_script( 'zamhb-date-range-picker-js', 'zamhb_daterangepicker_i18n', $calendar_translations );
	}
}
