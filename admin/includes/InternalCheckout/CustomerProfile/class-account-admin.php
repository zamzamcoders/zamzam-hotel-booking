<?php
/**
 * Customer Account Admin Handler.
 *
 * Manages admin-side customer account configuration and settings.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\CustomerProfile
 */

namespace Zamhb\Admin\InternalCheckout\CustomerProfile;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Account_Admin
 *
 * Handles admin settings for customer account features.
 */
class Account_Admin {

    /**
     * Account_Admin instance.
     *
     * @var Account_Admin|null
     */
    private static $instance = null;

    /**
     * Return the singleton instance.
     *
     * @return Account_Admin
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor.
     * Registers admin settings.
     */
    private function __construct() {
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    /**
     * Register account settings.
     */
    public function register_settings() {
        register_setting(
            'zamhb_account',
            'zamhb_account_settings',
            [
                'type'              => 'array',
                'sanitize_callback' => [ $this, 'sanitize_settings' ],
            ]
        );

        add_settings_section(
            'zamhb_account_general',
            __( 'General Account Settings', 'zamzam-hotel-booking' ),
            null,
            'zamhb_account'
        );

        add_settings_field(
            'zamhb_account_page',
            __( 'Account Page', 'zamzam-hotel-booking' ),
            [ $this, 'field_account_page' ],
            'zamhb_account',
            'zamhb_account_general'
        );

        add_settings_field(
            'zamhb_login_page',
            __( 'Login Page', 'zamzam-hotel-booking' ),
            [ $this, 'field_login_page' ],
            'zamhb_account',
            'zamhb_account_general'
        );

        add_settings_field(
            'zamhb_allow_registration',
            __( 'Allow Customer Registration', 'zamzam-hotel-booking' ),
            [ $this, 'field_allow_registration' ],
            'zamhb_account',
            'zamhb_account_general'
        );
    }

    /**
     * Sanitize account settings before they are stored.
     *
     * @param  mixed $input Raw submitted settings.
     * @return array
     */
    public function sanitize_settings( $input ) {
        $input = is_array( $input ) ? $input : [];

        return [
            'account_page'       => isset( $input['account_page'] ) ? absint( $input['account_page'] ) : 0,
            'login_page'         => isset( $input['login_page'] ) ? absint( $input['login_page'] ) : 0,
            'allow_registration' => empty( $input['allow_registration'] ) ? 0 : 1,
        ];
    }

    /**
     * Render account page dropdown field.
     */
    public function field_account_page() {
        $settings = get_option( 'zamhb_account_settings', [] );
        $page_id  = isset( $settings['account_page'] ) ? (int) $settings['account_page'] : 0;
        wp_dropdown_pages( [
            'name'             => 'zamhb_account_settings[account_page]',
            'selected'         => esc_attr( $page_id ),
            'show_option_none' => esc_html__( '— Select Page —', 'zamzam-hotel-booking' ),
        ] );
    }

    /**
     * Render login page dropdown field.
     */
    public function field_login_page() {
        $settings = get_option( 'zamhb_account_settings', [] );
        $page_id  = isset( $settings['login_page'] ) ? (int) $settings['login_page'] : 0;
        wp_dropdown_pages( [
            'name'             => 'zamhb_account_settings[login_page]',
            'selected'         => esc_attr( $page_id ),
            'show_option_none' => esc_html__( '— Select Page —', 'zamzam-hotel-booking' ),
        ] );
    }

    /**
     * Render allow registration checkbox field.
     */
    public function field_allow_registration() {
        $settings = get_option( 'zamhb_account_settings', [] );
        $value    = isset( $settings['allow_registration'] ) ? (int) $settings['allow_registration'] : 1;
        ?>
        <label>
            <input type="checkbox" name="zamhb_account_settings[allow_registration]" value="1" <?php checked( $value, 1 ); ?> />
            <?php esc_html_e( 'Enable customer registration on the login page.', 'zamzam-hotel-booking' ); ?>
        </label>
        <?php
    }
}
