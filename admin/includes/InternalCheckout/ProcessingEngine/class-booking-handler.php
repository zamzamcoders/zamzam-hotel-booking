<?php
/**
 * Native Checkout Booking Handler.
 *
 * Creates zamhb_booking posts from a validated checkout reservation payload.
 * Delegates all post-type registration and meta handling to the Zamhb
 * BookingCore class.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\ProcessingEngine
 */

namespace Zamhb\Admin\InternalCheckout\ProcessingEngine;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Booking_Handler
 *
 * Inserts zamhb_booking posts during native checkout completion.
 */
class Booking_Handler {

    /**
     * Insert a booking post from cart data.
     *
     * @param  array $cart  Canonical cart array from Helpers::get_cart().
     * @param  array $extra Additional booking fields.
     * @return int|\WP_Error Post ID on success, WP_Error on failure.
     */
    public static function insert_booking( array $cart, array $extra = [] ) {
        if ( empty( $cart['items'] ) || ! is_array( $cart['items'] ) ) {
            return new \WP_Error(
                'zamhb_empty_cart',
                esc_html__( 'Cannot create booking: reservation cart is empty.', 'zamzam-hotel-booking' ),
                [ 'status' => 400 ]
            );
        }

        $plugin = Plugin::instance();
        $booking_core = $plugin->get_booking_core();

        if ( ! $booking_core ) {
            return new \WP_Error(
                'zamhb_booking_core_missing',
                esc_html__( 'Booking system unavailable.', 'zamzam-hotel-booking' ),
                [ 'status' => 500 ]
            );
        }

        return $booking_core->create_booking_from_cart( $cart, $extra );
    }
}
