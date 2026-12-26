<?php
namespace Zamhb\Admin\Helpers;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Zamhb_Admin_Helpers {

	/**
	 * Display a fallback notice when a required plugin extension is not active.
	 *
	 * @param string $plugin_name  Plugin display name.
	 * @param string $plugin_slug  Plugin slug directory.
	 * @param string $plugin_url   Plugin activation URL.
	 * @param string $display      Notice class / display modifier.
	 * @since 1.0.0
	 */
	public static function zamhb_settings_fallback( $plugin_name, $plugin_slug, $plugin_url, $display = '' ) {
		$plugin_main_file = $plugin_slug . '/' . $plugin_slug . '.php';

		if ( ! is_plugin_active( $plugin_main_file ) ) {
			echo '<div class="zamhb-admin-notice ' . esc_html( $display ) . '">
			Please activate <a href="' . esc_attr( $plugin_url ) . '" target="_blank">' . esc_html( $plugin_name ) . '</a> extension to access this feature.
			</div>';
		}
	}

	/**
	 * Output the booking details calendar root element.
	 *
	 * @since 1.0.0
	 */
	public static function zamhb_booking_details_calendar_callback() {
		echo '<div id="zamhb-calendar-root"></div>';
	}
}
