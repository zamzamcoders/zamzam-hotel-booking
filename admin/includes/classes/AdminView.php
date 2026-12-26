<?php
namespace Zamhb\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class_alias( __NAMESPACE__ . '\ZAMHB_Admin_View', 'ZAMHB_Admin_View' );

class ZAMHB_Admin_View {
    
    public static function zamhb_show_payment_history_in_admin( $booking_id ) {

       
        $zamhb_booking_metaboxes = get_post_meta($booking_id, 'zamhb_booking_metaboxes', true);
        $booking_status = !empty($zamhb_booking_metaboxes['booking_status']) ? $zamhb_booking_metaboxes['booking_status'] : [];
        $total_price = !empty($zamhb_booking_metaboxes['total_price']) ? $zamhb_booking_metaboxes['total_price'] : 0;
        $total_due = !empty($zamhb_booking_metaboxes['total_due']) ? $zamhb_booking_metaboxes['total_due'] : 0;
        $payment_ids = !empty($zamhb_booking_metaboxes['payment_ids']) ? $zamhb_booking_metaboxes['payment_ids'] : [];

        $hotel_core = new ZAMHB_Core();
    
        echo '<div class="zamhb-payment-history"><h3>' . esc_html__( 'Payment History', 'zamzam-hotel-booking' ) . '</h3>';
        echo '<table class="wp-list-table"><thead><tr>';
        echo '<th>' . esc_html__( 'Date', 'zamzam-hotel-booking' ) . '</th>';
        echo '<th>' . esc_html__( 'Gateway', 'zamzam-hotel-booking' ) . '</th>';
        echo '<th>' . esc_html__( 'Note', 'zamzam-hotel-booking' ) . '</th>';
        echo '<th>' . esc_html__( 'Amount', 'zamzam-hotel-booking' ) . '</th>';
        echo '</tr></thead><tbody>';
    
        $total_paid = 0;
        $total_refunded = !empty($zamhb_booking_metaboxes['total_refunded']) ? $zamhb_booking_metaboxes['total_refunded'] : 0;


        

        foreach ( $payment_ids as $payment_id ) {
            $zamhb_payment_metaboxes = get_post_meta($payment_id, 'zamhb_payment_metaboxes', true);
            $amt   = !empty( $zamhb_payment_metaboxes['amount'] ) ? (float) $zamhb_payment_metaboxes['amount'] : 0;
            $curr  = !empty( $zamhb_payment_metaboxes['currency'] ) ? $zamhb_payment_metaboxes['currency'] : $hotel_core->get_zamhb_currency_symbol();
            $date  = get_the_date( '', $payment_id );
            $gate  = !empty( $zamhb_payment_metaboxes['gateway'] ) ? $zamhb_payment_metaboxes['gateway'] : '';
            $note  = !empty( $zamhb_payment_metaboxes['note'] ) ? $zamhb_payment_metaboxes['note'] : '';
            $total_paid += $amt;
            echo '<tr>';
            echo '<td>' . esc_html( $date ) . '</td>';
            echo '<td>' . esc_html( $gate ) . '</td>';
            echo '<td>' . esc_html( $note ) . '</td>';
            echo '<td>' . wp_kses_post( $hotel_core->zamhb_price($amt) ) . '</td>';
            echo '</tr>';
        }

        echo '<tr>';
        echo '<td colspan="3"><strong>' . esc_html__( 'Total Paid', 'zamzam-hotel-booking' ) . '</strong></td>';


        if(count($payment_ids) < 1 && in_array($booking_status, ['completed', 'processing'])) {
            $total_paid = $total_price;
        }

        if($total_refunded > 0) {
            $total_paid = !empty($zamhb_booking_metaboxes['total_paid']) ? $zamhb_booking_metaboxes['total_paid'] : 0;
        }

        echo '<td><strong>' . wp_kses_post( $hotel_core->zamhb_price($total_paid) ) . '</strong></td>';
        echo '</tr>';


        if($total_paid < $total_price) {
            $total_due = $total_price - $total_paid;
            echo '<tr>';
            echo '<td colspan="3"><strong>' . esc_html__( 'Total Due', 'zamzam-hotel-booking' ) . '</strong></td>';
            echo '<td><strong>' . wp_kses_post( $hotel_core->zamhb_price($total_due) ) . '</strong></td>';
            echo '</tr>';
        }
        
    
        echo '</tbody></table>';

        /**
         * Fires below the payment history table of a booking.
         *
         * @param int    $booking_id     Booking post ID.
         * @param array  $totals         total_price, total_paid and total_due.
         * @param string $booking_status Booking status.
         */
        do_action( 'zamhb_after_admin_payment_history', $booking_id, array(
            'total_price' => $total_price,
            'total_paid'  => $total_paid,
            'total_due'   => $total_due,
        ), $booking_status );

        echo '</div>';

    }
}