<?php
/**
 * PayPal Payment Gateway.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\PaymentPortals
 */

namespace Zamhb\Admin\InternalCheckout\PaymentPortals;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Paypal_Gateway
 */
class Paypal_Gateway extends Abstract_Gateway {

    /**
     * Constructor.
     */
    public function __construct() {
        $this->id          = 'paypal';
        $this->title       = __( 'PayPal', 'zamzam-hotel-booking' );
        $this->description = __( 'Pay securely via PayPal.', 'zamzam-hotel-booking' );
    }

    /**
     * Process PayPal payment.
     *
     * @param  string $order_id
     * @param  float  $amount
     * @param  string $currency
     * @param  array  $items
     * @return array|\WP_Error
     */
    public function process_payment( $order_id, $amount, $currency, array $items ) {
        $order_id = sanitize_text_field( $order_id );
        if ( empty( $order_id ) ) {
            return new \WP_Error( 'paypal_error', __( 'Invalid order ID for PayPal payment.', 'zamzam-hotel-booking' ) );
        }

        // Build PayPal redirect URL.
        $paypal_url = 'https://www.paypal.com/cgi-bin/webscr';
        $args       = [
            'cmd'           => '_xclick',
            'business'      => get_option( 'zamhb_paypal_email', '' ),
            'item_name'     => sprintf(
                /* translators: %s: Booking order ID. */
                __( 'Booking #%s', 'zamzam-hotel-booking' ),
                $order_id
            ),
            'amount'        => number_format( (float) $amount, 2, '.', '' ),
            'currency_code' => strtoupper( $currency ),
            'return'        => add_query_arg( [ 'payment' => 'success', 'order' => $order_id ], home_url( '/' ) ),
            'cancel_return' => add_query_arg( [ 'payment' => 'cancel', 'order' => $order_id ], home_url( '/' ) ),
            'notify_url'    => admin_url( 'admin-ajax.php' ) . '?action=zamhb_paypal_ipn',
        ];

        $redirect = $paypal_url . '?' . http_build_query( $args );

        return [
            'order_id'  => $order_id,
            'status'    => 'pending',
            'gateway'   => $this->id,
            'redirect'  => $redirect,
            'message'   => __( 'Redirecting to PayPal...', 'zamzam-hotel-booking' ),
        ];
    }
}
