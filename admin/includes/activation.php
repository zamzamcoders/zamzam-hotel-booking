<?php
namespace Zamhb\Admin\Installer;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class Zamhb_Admin_Installer {

	/**
	 * Register activation hooks and rewrite flush logic.
	 *
	 * @since 1.0.0
	 */
	public static function register() {
		register_activation_hook( ZAMHB_FILE, __CLASS__ . '::activate' );
		register_deactivation_hook( ZAMHB_FILE, __CLASS__ . '::deactivate' );

		add_action( 'init', __CLASS__ . '::maybe_flush_rewrite_rules', 999 );
		add_action( 'update_option_zamhb_settings', __CLASS__ . '::flush_rewrite_rules_on_base_change', 10, 2 );
	}

	/**
	 * Plugin activation tasks.
	 *
	 * @since 1.0.0
	 */
	public static function activate() {
		self::create_pages();
		self::schedule_rewrite_flush();
	}

	/**
	 * Plugin deactivation tasks.
	 *
	 * @since 1.0.0
	 */
	public static function deactivate() {
		self::clear_rewrite_rules_on_deactivation();
	}

	/**
	 * Create required plugin pages with shortcodes.
	 *
	 * @since 1.0.0
	 */
	public static function create_pages() {
		$pages = [
			'Zamzam Hotel Booking Archive'     => [ 'title' => 'Zamzam Hotel Booking Archive',     'shortcode' => '[zamhb_accomodation_grid]' ],
			'Zamzam Hotel Booking Search'      => [ 'title' => 'Zamzam Hotel Booking Search',      'shortcode' => '[zamhb_search_form]' ],
			'Zamzam Hotel Booking Search Result' => [ 'title' => 'Zamzam Hotel Booking Search Result', 'shortcode' => '[zamhb_accomodation_search_result]' ],
		];

		foreach ( $pages as $page_title => $page_data ) {
			$query = new \WP_Query( [
				'post_type'      => 'page',
				'title'          => $page_title,
				'posts_per_page' => 1,
			] );

			if ( ! $query->have_posts() ) {
				$page_id = wp_insert_post( [
					'post_title'   => $page_data['title'],
					'post_content' => $page_data['shortcode'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				] );

				if ( ! is_wp_error( $page_id ) ) {
					update_post_meta( $page_id, '_wp_page_template', $page_data['title'] );
				}
			}
		}
	}

	/**
	 * Schedule a rewrite rule flush on next init.
	 *
	 * @since 1.0.0
	 */
	public static function schedule_rewrite_flush() {
		update_option( 'zamhb_flush_rewrite_rules', 1, false );
	}

	/**
	 * Flush rewrite rules if flag is set.
	 *
	 * @since 1.0.0
	 */
	public static function maybe_flush_rewrite_rules() {
		if ( get_option( 'zamhb_flush_rewrite_rules' ) ) {
			delete_option( 'zamhb_flush_rewrite_rules' );
			flush_rewrite_rules();
		}
	}

	/**
	 * On deactivation drop the stored rules; WordPress rebuilds them on the next
	 * request, which no longer registers the plugin's post types.
	 *
	 * @since 1.0.0
	 */
	public static function clear_rewrite_rules_on_deactivation() {
		delete_option( 'zamhb_flush_rewrite_rules' );
		delete_option( 'rewrite_rules' );
	}

	/**
	 * The accommodation base slug comes from the settings; rebuild the rules
	 * when it changes.
	 *
	 * @param mixed $old_value Old option value.
	 * @param mixed $new_value New option value.
	 * @since 1.0.0
	 */
	public static function flush_rewrite_rules_on_base_change( $old_value, $new_value ) {
		$old_base = is_array( $old_value ) ? (string) ( $old_value['accomodation_base_name'] ?? '' ) : '';
		$new_base = is_array( $new_value ) ? (string) ( $new_value['accomodation_base_name'] ?? '' ) : '';

		if ( $old_base !== $new_base ) {
			self::schedule_rewrite_flush();
		}
	}
}
