<?php
/**
 * Customer Account Controller.
 *
 * Manages frontend customer dashboard, login, and account pages.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\CustomerProfile
 */

namespace Zamhb\Admin\InternalCheckout\CustomerProfile;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Account
 *
 * Handles customer account page routing and template loading.
 */
class Account {

    /**
     * Account instance.
     *
     * @var Account|null
     */
    private static $instance = null;

    /**
     * @var Customer
     */
    public $customer;

    /**
     * @var Bookings
     */
    public $bookings;

    /**
     * Return the singleton instance.
     *
     * @return Account
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor.
     * Hooks all account-related WordPress hooks exactly once.
     */
    private function __construct() {
        $this->customer = new Customer();
        $this->bookings = new Bookings();

        if ( did_action( 'init' ) ) {
            $this->init();
        } else {
            add_action( 'init', [ $this, 'init' ], 20 );
        }
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 20 );
        add_shortcode( 'zamhb_account', [ $this, 'render_account_page' ] );
        add_shortcode( 'zamhb_login', [ $this, 'render_login_form' ] );
    }

    /**
     * Initialize account endpoints and ensure the account page exists.
     */
    public function init() {
        if ( get_option( 'permalink_structure' ) ) {
            add_rewrite_endpoint( 'zamhb-account', EP_ROOT | EP_PAGES );
            add_rewrite_endpoint( 'zamhb-bookings', EP_ROOT | EP_PAGES );
            add_rewrite_endpoint( 'zamhb-settings', EP_ROOT | EP_PAGES );
        }

        self::ensure_page();
    }

    /**
     * Find the customer account page ID.
     *
     * @return int Page ID or 0 when missing.
     */
    public static function page_id() {
        $settings = get_option( 'zamhb_settings', [] );
        $page_id  = (int) get_option( 'zamhb_account_page_id', 0 );

        if ( ! $page_id && ! empty( $settings['account-page'] ) ) {
            $page_id = (int) $settings['account-page'];
        }

        if ( $page_id && get_post_status( $page_id ) === 'publish' ) {
            $content = (string) get_post_field( 'post_content', $page_id );
            if ( has_shortcode( $content, 'zamhb_account' ) || false !== strpos( $content, '[zamhb_account' ) ) {
                return $page_id;
            }
        }

        $candidates = get_posts( [
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'posts_per_page' => 100,
            'orderby'        => 'ID',
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ] );

        foreach ( $candidates as $candidate ) {
            $content = (string) $candidate->post_content;
            if ( has_shortcode( $content, 'zamhb_account' ) || false !== strpos( $content, '[zamhb_account' ) ) {
                update_option( 'zamhb_account_page_id', (int) $candidate->ID );
                return (int) $candidate->ID;
            }
        }

        return 0;
    }

    /**
     * Create the customer account dashboard page automatically if missing,
     * and wire it into plugin settings when empty.
     *
     * @return int Page ID or 0 on failure.
     */
    public static function ensure_page() {
        $page_id = self::page_id();

        if ( ! $page_id ) {
            $created = wp_insert_post( [
                'post_title'   => __( 'My Account', 'zamzam-hotel-booking' ),
                'post_name'    => 'zamhb-account',
                'post_content' => '[zamhb_account]',
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ] );

            if ( is_wp_error( $created ) || ! $created ) {
                return 0;
            }

            $page_id = (int) $created;
            update_option( 'zamhb_account_page_id', $page_id );
        }

        $settings = get_option( 'zamhb_settings', [] );
        if ( is_array( $settings ) && empty( $settings['account-page'] ) ) {
            $settings['account-page'] = (string) $page_id;
            update_option( 'zamhb_settings', $settings );
        }

        return $page_id;
    }

    /**
     * Account dashboard URL.
     *
     * @return string
     */
    public function get_account_url() {
        $page_id = self::ensure_page();
        return $page_id ? (string) get_permalink( $page_id ) : home_url( '/' );
    }

    /**
     * URL for a specific account tab.
     *
     * @param  string $tab dashboard|bookings|account
     * @return string
     */
    public function get_tab_url( $tab ) {
        $tab = sanitize_key( (string) $tab );
        return add_query_arg( 'tab', $tab, $this->get_account_url() );
    }

    /**
     * Logout URL returning to the account login screen.
     *
     * @return string
     */
    public function get_logout_url() {
        return wp_logout_url( $this->get_account_url() );
    }

    /**
     * Render a template inside CustomerProfile/templates/.
     *
     * @param string $file Relative template filename.
     */
    public function render_template( $file ) {
        $account  = $this;
        $bookings = $this->bookings;
        $path     = __DIR__ . '/templates/' . ltrim( basename( (string) $file ), '/' );
        if ( file_exists( $path ) ) {
            require $path;
        }
    }

    /**
     * Enqueue account page assets.
     */
    public function enqueue_assets() {
        $page_id = self::page_id();
        if ( ! $page_id || ! is_page( $page_id ) ) {
            return;
        }

        $js_rel = 'admin/includes/InternalCheckout/CustomerProfile/assets/js/account.js';
        if ( file_exists( ZAMHB_PATH . $js_rel ) ) {
            wp_enqueue_script(
                'zamhb-account',
                ZAMHB_URL . $js_rel,
                [ 'jquery' ],
                filemtime( ZAMHB_PATH . $js_rel ),
                true
            );

            wp_localize_script( 'zamhb-account', 'zamhbNativeAccount', [
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'zamhb_native_account_nonce' ),
                'i18n'    => [
                    'loading'      => __( 'Loading…', 'zamzam-hotel-booking' ),
                    'processing'   => __( 'Processing…', 'zamzam-hotel-booking' ),
                    'genericError' => __( 'Something went wrong. Please try again.', 'zamzam-hotel-booking' ),
                ],
            ] );
        }

        wp_enqueue_style( 'dashicons' );
    }

    /**
     * Render the main account page shortcode.
     *
     * @return string HTML output.
     */
    public function render_account_page() {
        if ( ! is_user_logged_in() ) {
            return $this->render_login_form();
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard';
        if ( ! in_array( $active_tab, [ 'dashboard', 'bookings', 'account' ], true ) ) {
            $active_tab = 'dashboard';
        }

        $account  = $this;
        $bookings = $this->bookings;

        ob_start();

        $view_file = __DIR__ . '/templates/account-page.php';
        if ( file_exists( $view_file ) ) {
            require $view_file;
        } else {
            echo '<div class="zamhb-notice error">';
            echo esc_html__( 'Account dashboard template not found.', 'zamzam-hotel-booking' );
            echo '</div>';
        }

        return ob_get_clean();
    }

    /**
     * Render login form shortcode.
     *
     * @return string HTML output.
     */
    public function render_login_form() {
        $account = $this;

        ob_start();

        $view_file = __DIR__ . '/templates/login.php';
        if ( file_exists( $view_file ) ) {
            require $view_file;
        } else {
            echo '<div class="zamhb-notice error">';
            echo esc_html__( 'Login template not found.', 'zamzam-hotel-booking' );
            echo '</div>';
        }

        return ob_get_clean();
    }
}

if ( ! class_exists( 'ZAMHB_Native_Account' ) ) {
    class_alias( __NAMESPACE__ . '\Account', 'ZAMHB_Native_Account' );
}
