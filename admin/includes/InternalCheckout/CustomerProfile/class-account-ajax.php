<?php
/**
 * Customer Account AJAX Handler.
 *
 * Handles AJAX requests for the customer account area.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\CustomerProfile
 */

namespace Zamhb\Admin\InternalCheckout\CustomerProfile;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Account_Ajax
 *
 * Handles customer-facing AJAX actions.
 */
class Account_Ajax {

    /**
     * Account_Ajax instance.
     *
     * @var Account_Ajax|null
     */
    private static $instance = null;

    /**
     * Return the singleton instance.
     *
     * @return Account_Ajax
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Private constructor.
     * Registers AJAX handlers.
     */
    private function __construct() {
        add_action( 'wp_ajax_zamhb_account_cancel_booking', [ $this, 'ajax_cancel_booking' ] );
        add_action( 'wp_ajax_nopriv_zamhb_account_cancel_booking', [ $this, 'ajax_cancel_booking' ] );
        add_action( 'wp_ajax_zamhb_account_update_profile', [ $this, 'ajax_update_profile' ] );
        add_action( 'wp_ajax_nopriv_zamhb_account_update_profile', [ $this, 'ajax_update_profile' ] );
    }

    /**
     * Common AJAX authorization.
     *
     * @return int|false Current user ID on success, false on failure.
     */
    private function authorize() {
        check_ajax_referer( 'zamhb_account_nonce', 'security' );

        $user_id = get_current_user_id();
        if ( ! $user_id ) {
            wp_send_json_error( __( 'Please log in to perform this action.', 'zamzam-hotel-booking' ), 401 );
        }

        return $user_id;
    }

    /**
     * AJAX: Cancel a booking from the customer account.
     */
    public function ajax_cancel_booking() {
        check_ajax_referer( 'zamhb_account_nonce', 'security' );

        $user_id = $this->authorize();
        if ( ! $user_id ) {
            return;
        }

        $booking_id = isset( $_POST['booking_id'] ) ? absint( wp_unslash( $_POST['booking_id'] ) ) : 0;
        if ( ! $booking_id ) {
            wp_send_json_error( __( 'Booking ID is required.', 'zamzam-hotel-booking' ), 400 );
        }

        // Verify ownership.
        $booking_user = get_post_field( 'post_author', $booking_id );
        if ( (int) $booking_user !== $user_id && ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'You do not have permission to cancel this booking.', 'zamzam-hotel-booking' ), 403 );
        }

        $result = wp_update_post( [
            'ID'          => $booking_id,
            'post_status' => 'cancelled',
        ] );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message(), 500 );
        }

        // Send cancellation email.
        \Zamhb\Admin\InternalCheckout\ProcessingEngine\Email_Handler::send_cancellation( $booking_id );

        wp_send_json_success( [
            'booking_id' => $booking_id,
            'status'     => 'cancelled',
        ] );
    }

    /**
     * AJAX: Update customer profile from account page.
     */
    public function ajax_update_profile() {
        check_ajax_referer( 'zamhb_account_nonce', 'security' );

        $user_id = $this->authorize();
        if ( ! $user_id ) {
            return;
        }

        $fields = [
            'first_name' => sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) ),
            'last_name'  => sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) ),
            'email'      => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
        ];

        $updated = wp_update_user( array_merge( [ 'ID' => $user_id ], $fields ) );

        if ( is_wp_error( $updated ) ) {
            wp_send_json_error( $updated->get_error_message(), 400 );
        }

        wp_send_json_success( [
            'user' => [
                'id'         => $user_id,
                'first_name' => $fields['first_name'],
                'last_name'  => $fields['last_name'],
                'email'      => $fields['email'],
            ],
        ] );
    }
}
