<?php
/**
 * Payment Gateway Manager.
 *
 * Registers, loads, and dispatches to payment gateways.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\PaymentPortals
 */

namespace Zamhb\Admin\InternalCheckout\PaymentPortals;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Gateway_Manager
 *
 * Manages all registered payment gateways for native checkout.
 */
class Gateway_Manager {

    /**
     * Registered gateway instances.
     *
     * @var Abstract_Gateway[]
     */
    private $gateways = [];

    /**
     * Singleton instance.
     *
     * @var Gateway_Manager|null
     */
    private static $instance = null;

    /**
     * Return the singleton instance.
     *
     * @return Gateway_Manager
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor.
     * Registers built-in gateways.
     */
    private function __construct() {
        $this->register_gateway( new Bacs_Gateway() );
        $this->register_gateway( new Cod_Gateway() );
        $this->register_gateway( new Paypal_Gateway() );

        // Allow other plugins to register gateways.
        add_action( 'zamhb_native_checkout_register_gateways', [ $this, 'register_external_gateways' ], 10 );
    }

    /**
     * Register a gateway instance.
     *
     * @param  Abstract_Gateway $gateway
     * @return void
     */
    public function register_gateway( Abstract_Gateway $gateway ) {
        $id = $gateway->get_id();
        if ( empty( $id ) ) {
            return;
        }
        $this->gateways[ $id ] = $gateway;
    }

    /**
     * Hook for external gateway registration.
     *
     * @param  Gateway_Manager $manager
     * @return void
     */
    public function register_external_gateways( $manager ) {
        // Filters can add gateways via $manager->register_gateway( ... ).
    }

    /**
     * Get a gateway by ID.
     *
     * @param  string $id
     * @return Abstract_Gateway|null
     */
    public function get_gateway( $id ) {
        $id = sanitize_key( $id );
        return isset( $this->gateways[ $id ] ) ? $this->gateways[ $id ] : null;
    }

    /**
     * Get all registered gateways.
     *
     * @return Abstract_Gateway[]
     */
    public function get_all_gateways() {
        return $this->gateways;
    }

    /**
     * Get enabled gateways based on settings.
     *
     * @return Abstract_Gateway[]
     */
    public function get_enabled_gateways() {
        $settings = get_option( 'zamhb_settings', [] );
        $gw_opts  = ( isset( $settings['payment-gateways'] ) && is_array( $settings['payment-gateways'] ) )
            ? $settings['payment-gateways']
            : [];

        $result = [];
        foreach ( $this->gateways as $id => $gateway ) {
            $flag_key = 'gateway-' . $id . '-enable';
            if ( array_key_exists( $flag_key, $gw_opts ) ) {
                $is_enabled = (bool) $gw_opts[ $flag_key ];
            } elseif ( array_key_exists( $flag_key, $settings ) ) {
                $is_enabled = (bool) $settings[ $flag_key ];
            } else {
                $is_enabled = ! empty( $gw_opts[ $id ] );
            }

            if ( $is_enabled ) {
                $result[ $id ] = $gateway;
            }
        }

        return $result;
    }

    /**
     * Process a payment through the specified gateway.
     *
     * @param  string $gateway_id
     * @param  string $order_id
     * @param  float  $amount
     * @param  string $currency
     * @param  array  $items
     * @return array|\WP_Error
     */
    public function process_payment( $gateway_id, $order_id, $amount, $currency, array $items ) {
        $gateway = $this->get_gateway( $gateway_id );
        if ( ! $gateway ) {
            return new \WP_Error(
                'zamhb_gateway_not_found',
                sprintf(
                    /* translators: %s: Payment gateway ID. */
                    __( 'Payment gateway "%s" not found.', 'zamzam-hotel-booking' ),
                    esc_html( $gateway_id )
                ),
                [ 'status' => 404 ]
            );
        }

        return $gateway->process_payment( $order_id, $amount, $currency, $items );
    }
}

if ( ! class_exists( 'ZAMHB_Native_Gateway_Manager' ) ) {
    class_alias( __NAMESPACE__ . '\Gateway_Manager', 'ZAMHB_Native_Gateway_Manager' );
}
