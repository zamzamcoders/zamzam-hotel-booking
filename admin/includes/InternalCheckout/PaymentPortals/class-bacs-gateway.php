<?php
/**
 * BACS (Direct Bank Transfer) Payment Gateway.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\PaymentPortals
 */

namespace Zamhb\Admin\InternalCheckout\PaymentPortals;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Bacs_Gateway
 */
class Bacs_Gateway extends Abstract_Gateway {

    /**
     * Constructor.
     */
    public function __construct() {
        $this->id          = 'bacs';
        $this->title       = __( 'Direct Bank Transfer', 'zamzam-hotel-booking' );
        $this->description = __( 'Make your payment directly into our bank account. Please use your Order ID as the payment reference.', 'zamzam-hotel-booking' );
    }

    /**
     * Process BACS payment.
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
            return new \WP_Error( 'bacs_error', __( 'Invalid order ID for BACS payment.', 'zamzam-hotel-booking' ) );
        }

        return [
            'order_id' => $order_id,
            'status'   => 'on-hold',
            'gateway'  => $this->id,
            'message'  => __( 'Bank transfer order created successfully.', 'zamzam-hotel-booking' ),
        ];
    }
}
