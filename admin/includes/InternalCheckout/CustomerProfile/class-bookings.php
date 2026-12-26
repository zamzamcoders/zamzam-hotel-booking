<?php
/**
 * Customer Bookings Query.
 *
 * Retrieves and formats customer bookings for the account dashboard.
 *
 * @package Zamzam_Hotel_Booking
 * @subpackage Zamhb\Admin\InternalCheckout\CustomerProfile
 */

namespace Zamhb\Admin\InternalCheckout\CustomerProfile;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Bookings
 *
 * Handles customer booking queries and formatting.
 */
class Bookings {

    /**
     * Get bookings for a specific user.
     *
     * @param  int   $user_id
     * @param  array $args Query arguments.
     * @return array
     */
    public static function get_for_user( $user_id, array $args = [] ) {
        $user_id = (int) $user_id;
        if ( ! $user_id ) {
            return [];
        }

        $defaults = [
            'post_type'      => 'zamhb_booking',
            'author'         => $user_id,
            'posts_per_page' => 20,
            'post_status'    => [ 'publish', 'on-hold', 'confirmed', 'completed', 'cancelled', 'refunded' ],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        $query_args = wp_parse_args( $args, $defaults );
        $query      = new \WP_Query( $query_args );

        $bookings = [];
        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $bookings[] = self::format_booking( get_the_ID() );
            }
        }
        wp_reset_postdata();

        return $bookings;
    }

    /**
     * Format a booking post for display.
     *
     * @param  int $post_id
     * @return array
     */
    public static function format_booking( $post_id ) {
        $post_id = (int) $post_id;
        if ( ! $post_id ) {
            return [];
        }

        $meta = get_post_meta( $post_id );
        $meta = array_map( function ( $v ) {
            return is_array( $v ) && count( $v ) === 1 ? $v[0] : $v;
        }, $meta );

        return [
            'id'              => $post_id,
            'status'          => get_post_status( $post_id ),
            'date_created'    => get_the_date( 'Y-m-d H:i:s', $post_id ),
            'accomodation_id' => (int) ( $meta['zamhb_accomodation_id'] ?? 0 ),
            'check_in'        => $meta['zamhb_check_in'] ?? '',
            'check_out'       => $meta['zamhb_check_out'] ?? '',
            'guests'          => (int) ( $meta['zamhb_guests'] ?? 1 ),
            'rooms'           => (int) ( $meta['zamhb_rooms'] ?? 1 ),
            'total_price'     => (float) ( $meta['zamhb_total_price'] ?? 0 ),
            'currency'        => strtoupper( $meta['zamhb_currency'] ?? 'USD' ),
            'customer_email'  => $meta['zamhb_customer_email'] ?? '',
            'customer_name'   => $meta['zamhb_customer_name'] ?? '',
        ];
    }

    /**
     * Get a single booking by ID if it belongs to the user.
     *
     * @param  int $user_id
     * @param  int $booking_id
     * @return array|false
     */
    public static function get_by_id( $user_id, $booking_id ) {
        $user_id    = (int) $user_id;
        $booking_id = (int) $booking_id;

        if ( ! $user_id || ! $booking_id ) {
            return false;
        }

        $booking = get_post( $booking_id );
        if ( ! $booking || (int) $booking->post_author !== $user_id ) {
            return false;
        }

        return self::format_booking( $booking_id );
    }

    /**
     * Compute dashboard KPI counts for a user.
     *
     * @param  \WP_User|int $user
     * @return array{total:int,active:int,upcoming:int,cancelled:int}
     */
    public function get_dashboard_stats( $user ) {
        $customer = new Customer();
        $ids      = $customer->get_user_booking_ids( $user );
        $today    = gmdate( 'Y-m-d' );

        $stats = [
            'total'     => count( $ids ),
            'active'    => 0,
            'upcoming'  => 0,
            'cancelled' => 0,
        ];

        foreach ( $ids as $bid ) {
            $meta   = get_post_meta( $bid, 'zamhb_booking_metaboxes', true );
            $meta   = is_array( $meta ) ? $meta : [];
            $status = strtolower( (string) ( $meta['booking_status'] ?? get_post_status( $bid ) ) );
            $start  = (string) ( $meta['booking_start_date'] ?? '' );

            if ( in_array( $status, [ 'cancelled', 'refunded', 'failed' ], true ) ) {
                $stats['cancelled']++;
            } else {
                $stats['active']++;
                if ( '' !== $start && $start >= $today ) {
                    $stats['upcoming']++;
                }
            }
        }

        return $stats;
    }

    /**
     * Build a view-model row for the dashboard / bookings table.
     *
     * @param  int $post_id
     * @return array
     */
    public function get_row_view( $post_id ) {
        $post_id = (int) $post_id;
        if ( ! $post_id || 'zamhb_booking' !== get_post_type( $post_id ) ) {
            return [];
        }

        $meta   = get_post_meta( $post_id, 'zamhb_booking_metaboxes', true );
        $meta   = is_array( $meta ) ? $meta : [];
        $acc_id = (int) ( $meta['booking_accomodation_id'] ?? get_post_meta( $post_id, 'zamhb_accomodation_id', true ) );
        $start  = (string) ( $meta['booking_start_date'] ?? get_post_meta( $post_id, 'zamhb_check_in', true ) );
        $end    = (string) ( $meta['booking_end_date'] ?? get_post_meta( $post_id, 'zamhb_check_out', true ) );
        $total  = (float) ( $meta['total_price'] ?? get_post_meta( $post_id, 'zamhb_total_price', true ) );
        $status = sanitize_key( (string) ( $meta['booking_status'] ?? get_post_status( $post_id ) ) );

        $statuses     = \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_get_booking_statuses();
        $status_label = isset( $statuses[ $status ] ) ? $statuses[ $status ] : ucfirst( str_replace( '-', ' ', $status ) );
        $core         = new \Zamhb\Admin\Classes\CoreEngine();

        return [
            'id'              => $post_id,
            'accomodation'    => $acc_id ? get_the_title( $acc_id ) : get_the_title( $post_id ),
            'check_in'        => $start,
            'check_out'       => $end,
            'check_in_label'  => $start ? \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_format_date( $start ) : '—',
            'check_out_label' => $end ? \Zamhb\Admin\Classes\ZAMHB_Helper::zamhb_format_date( $end ) : '—',
            'total'           => $total,
            'total_html'      => $core->zamhb_price( $total ),
            'status'          => $status,
            'status_label'    => $status_label,
            'can_cancel'      => ! in_array( $status, [ 'cancelled', 'refunded', 'completed', 'failed' ], true ),
        ];
    }
}

if ( ! class_exists( 'ZAMHB_Native_Account_Bookings' ) ) {
    class_alias( __NAMESPACE__ . '\Bookings', 'ZAMHB_Native_Account_Bookings' );
}
