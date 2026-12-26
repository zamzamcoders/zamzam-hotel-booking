<?php
/**
 * Cash on Delivery Payment Gateway.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\PaymentPortals
 */

namespace Zamhb\Admin\InternalCheckout\PaymentPortals;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Cod_Gateway
 */
class Cod_Gateway extends Abstract_Gateway {

    /**
     * Constructor.
     */
    public function __construct() {
        $this->id          = 'cod';
        $this->title       = __( 'Cash on Delivery', 'zamzam-hotel-booking' );
        $this->description = __( 'Pay with cash upon arrival.', 'zamzam-hotel-booking' );
    }

    /**
     * Process COD payment.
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
            return new \WP_Error( 'cod_error', __( 'Invalid order ID for COD payment.', 'zamzam-hotel-booking' ) );
        }

        return [
            'order_id' => $order_id,
            'status'   => 'on-hold',
            'gateway'  => $this->id,
            'message'  => __( 'Cash on delivery order created successfully.', 'zamzam-hotel-booking' ),
        ];
    }
}
