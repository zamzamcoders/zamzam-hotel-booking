<?php
/**
 * Native Checkout Email Handler.
 *
 * Sends booking confirmation and cancellation emails during native checkout.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\ProcessingEngine
 */

namespace Zamhb\Admin\InternalCheckout\ProcessingEngine;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Email_Handler
 *
 * Handles transactional email notifications for native checkout.
 */
class Email_Handler {

    /**
     * Send a booking confirmation email to the customer and admin.
     *
     * @param  int   $booking_id Booking post ID.
     * @param  array $booking_data Booking meta data.
     * @return bool True on success.
     */
    public static function send_confirmation( $booking_id, array $booking_data = [] ) {
        $booking_id = (int) $booking_id;
        if ( ! $booking_id ) {
            return false;
        }

        $customer_email = get_post_meta( $booking_id, 'zamhb_customer_email', true );
        if ( empty( $customer_email ) && isset( $booking_data['customer_email'] ) ) {
            $customer_email = sanitize_email( $booking_data['customer_email'] );
        }

        if ( empty( $customer_email ) || ! is_email( $customer_email ) ) {
            return false;
        }

        /* translators: %d: Booking ID */
        $subject = sprintf( __( 'Booking Confirmation #%d', 'zamzam-hotel-booking' ), $booking_id );

        $message = sprintf(
            /* translators: 1: Booking ID, 2: Site name */
            __( 'Thank you for your reservation! Your booking #%1$d has been successfully confirmed. Visit %2$s for details.', 'zamzam-hotel-booking' ),
            $booking_id,
            get_bloginfo( 'name' )
        );

        $headers = [ 'Content-Type: text/html; charset=UTF-8' ];

        $sent = wp_mail( $customer_email, $subject, wpautop( $message ), $headers );

        // Notify admin as well.
        $admin_email = get_option( 'admin_email' );
        if ( ! empty( $admin_email ) && is_email( $admin_email ) ) {
            /* translators: %d: Booking ID */
            $admin_subject = sprintf( __( 'New Booking Received #%d', 'zamzam-hotel-booking' ), $booking_id );
            wp_mail( $admin_email, $admin_subject, wpautop( $message ), $headers );
        }

        return $sent;
    }

    /**
     * Send a cancellation email.
     *
     * @param  int    $booking_id Booking post ID.
     * @param  string $reason     Cancellation reason.
     * @return bool True on success.
     */
    public static function send_cancellation( $booking_id, $reason = '' ) {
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
