<?php
/**
 * Native Checkout Loader.
 *
 * Bootstraps the native checkout feature.
 * Registers post types, initializes core classes, and hooks into WordPress.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout
 */

namespace Zamhb\Admin\InternalCheckout;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Checkout_Loader
 *
 * Initializes all native checkout components.
 */
class Checkout_Loader {

    /**
     * Checkout_Loader instance.
     *
     * @var Checkout_Loader|null
     */
    private static $instance = null;

    /**
     * Return the singleton instance.
     *
     * @return Checkout_Loader
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor.
     * Loads dependencies and initializes components.
     */
    private function __construct() {
        $this->load_dependencies();

        if ( did_action( 'init' ) ) {
            $this->init();
        } else {
            add_action( 'init', [ $this, 'init' ], 15 );
        }
    }

    /**
     * Require all Native Checkout module files in dependency order.
     */
    private function load_dependencies() {
        $base  = __DIR__ . '/';
        $files = [
            'ProcessingEngine/helpers.php',
            'ProcessingEngine/class-pricing.php',
            'ProcessingEngine/class-coupon.php',
            'ProcessingEngine/class-email-handler.php',
            'ProcessingEngine/class-booking-handler.php',
            'ProcessingEngine/class-checkout.php',
            'PaymentPortals/abstract-gateway.php',
            'PaymentPortals/class-cod-gateway.php',
            'PaymentPortals/class-bacs-gateway.php',
            'PaymentPortals/class-paypal-gateway.php',
            'PaymentPortals/class-gateway-manager.php',
            'CustomerProfile/class-customer.php',
            'CustomerProfile/class-bookings.php',
            'CustomerProfile/class-cancellation-email.php',
            'CustomerProfile/class-account.php',
            'CustomerProfile/class-account-ajax.php',
            'CustomerProfile/class-account-admin.php',
        ];

        foreach ( $files as $file ) {
            $path = $base . $file;
            if ( file_exists( $path ) ) {
                require_once $path;
            }
        }
    }

    /**
     * Initialize native checkout components.
     * Runs on plugins_loaded.
     */
    public function init() {
        // Only load if native checkout is enabled.
        if ( ! \Zamhb\Admin\InternalCheckout\ProcessingEngine\Helpers::is_enabled() ) {
            return;
        }

        // Ensure checkout & account pages exist once WordPress rewrite & translations are ready.
        if ( did_action( 'init' ) ) {
            \Zamhb\Admin\InternalCheckout\ProcessingEngine\Helpers::ensure_page();
            \Zamhb\Admin\InternalCheckout\CustomerProfile\Account::ensure_page();
        } else {
            add_action( 'init', [ \Zamhb\Admin\InternalCheckout\ProcessingEngine\Helpers::class, 'ensure_page' ], 20 );
            add_action( 'init', [ \Zamhb\Admin\InternalCheckout\CustomerProfile\Account::class, 'ensure_page' ], 20 );
        }

        // Initialize core classes (they self-register hooks).
        \Zamhb\Admin\InternalCheckout\ProcessingEngine\Checkout::instance();
        \Zamhb\Admin\InternalCheckout\PaymentPortals\Gateway_Manager::instance();
        \Zamhb\Admin\InternalCheckout\CustomerProfile\Account::instance();
        \Zamhb\Admin\InternalCheckout\CustomerProfile\Account_Ajax::instance();
        \Zamhb\Admin\InternalCheckout\CustomerProfile\Account_Admin::instance();

        // Schedule hourly cleanup of stale reservations.
        add_action( 'zamhb_native_checkout_cleanup', [ $this, 'schedule_cleanup' ] );
        if ( ! wp_next_scheduled( 'zamhb_native_checkout_cleanup' ) ) {
            wp_schedule_event( time(), 'hourly', 'zamhb_native_checkout_cleanup' );
        }

        // Run cleanup on the hook.
        add_action( 'zamhb_native_checkout_cleanup', function () {
            \Zamhb\Admin\InternalCheckout\ProcessingEngine\Helpers::cleanup_stale_reservations();
        } );
    }

    /**
     * Schedule cleanup event (backward compatibility).
     */
    public function schedule_cleanup() {
        // Hooked to run cleanup, kept for backward compatibility.
    }
}

// Initialize the loader.
Checkout_Loader::instance();
