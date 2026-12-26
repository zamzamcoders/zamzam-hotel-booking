<?php
/**
 * Cancellation Email Handler.
 *
 * Sends cancellation notifications for customer account bookings.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\CustomerProfile
 */

namespace Zamhb\Admin\InternalCheckout\CustomerProfile;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Cancellation_Email
 *
 * Handles booking cancellation emails for customer account.
 */
class Cancellation_Email {

    /**
     * Send cancellation email for a booking.
     *
     * @param  int    $booking_id
     * @param  string $reason
     * @return bool
     */
    public static function send( $booking_id, $reason = '' ) {
        $booking_id = (int) $booking_id;
        if ( ! $booking_id ) {
            return false;
        }

        $customer_email = get_post_meta( $booking_id, 'zamhb_customer_email', true );
        if ( empty( $customer_email ) || ! is_email( $customer_email ) ) {
            return false;
        }

        /* translators: %d: Booking ID */
        $subject = sprintf( __( 'Booking Cancelled #%d', 'zamzam-hotel-booking' ), $booking_id );

        $message = sprintf(
            /* translators: 1: Booking ID, 2: Cancellation reason */
            __( 'Your booking #%1$d has been cancelled. Reason: %2$s', 'zamzam-hotel-booking' ),
            $booking_id,
            ! empty( $reason ) ? sanitize_text_field( $reason ) : __( 'Requested by user', 'zamzam-hotel-booking' )
        );

        $headers = [ 'Content-Type: text/html; charset=UTF-8' ];

        return wp_mail( $customer_email, $subject, wpautop( $message ), $headers );
    }
}
