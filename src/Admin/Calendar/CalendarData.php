<?php
namespace Zamhb\Admin\Calendar;

if ( ! defined( 'ABSPATH' ) ) exit;

class CalendarData {
    private array  $active   = [ 'processing', 'completed', 'on-hold', 'deposit-payment' ];
    private array  $excluded = [ 'cancelled', 'refunded', 'failed', 'trash' ];
    private ?array $bookings = null;
    private ?array $rooms    = null;
    private string $today;

    public function __construct() {
        $this->today = current_time( 'Y-m-d' );
    }

    public function get_month( string $month = '', string $room_id = 'all', string $status_filter = 'all' ): array {
        if ( ! preg_match( '/^\d{4}-\d{2}$/', $month ) ) {
            $month = substr( $this->today, 0, 7 );
        }

        $room_filter = ( $room_id !== '' && $room_id !== 'all' && is_numeric( $room_id ) )
            ? (int) $room_id
            : 'all';

        $allowed_status_filters = [ 'all', 'completed', 'processing', 'pending', 'deposit-payment', 'on-hold', 'blocked' ];
        $status_val = in_array( $status_filter, $allowed_status_filters, true ) ? $status_filter : 'all';

        $all_bookings = $this->bookings();
        $bookings     = $this->filter_bookings( $all_bookings, $room_filter, $status_val );
        $rooms        = $this->rooms();
        $units        = $this->total_units( $room_filter );

        [ $year, $mon ] = array_map( 'intval', explode( '-', $month ) );
        $first_ts   = strtotime( sprintf( '%04d-%02d-01', $year, $mon ) );
        $days_count = (int) gmdate( 't', $first_ts );
        // Monday = 0 .. Sunday = 6
        $first_dow  = ( (int) gmdate( 'N', $first_ts ) ) - 1;

        $days = [];
        for ( $d = 1; $d <= $days_count; $d++ ) {
            $date = sprintf( '%04d-%02d-%02d', $year, $mon, $d );
            $days[] = $this->build_day( $date, $d, $bookings, $units );
        }

        return [
            'today'       => $this->today,
            'month'       => $month,
            'monthLabel'  => gmdate( 'F Y', $first_ts ),
            'firstDow'    => $first_dow,
            'roomId'      => $room_filter === 'all' ? 'all' : (string) $room_filter,
            'status'      => $status_val,
            'rooms'       => $rooms,
            'totalUnits'  => $units,
            'days'        => $days,
        ];
    }

    private function build_day( string $date, int $day_num, array $bookings, int $units ): array {
        $arrivals   = [];
        $departures = [];
        $in_house   = [];
        $occ        = 0;
        $blocked    = false;

        foreach ( $bookings as $b ) {
            $status = $b['status'];
            if ( in_array( $status, $this->excluded, true ) ) {
                continue;
            }

            if ( $status === 'blocked' && $this->covers( $b, $date ) ) {
                $blocked = true;
            }

            $row = $this->format_row( $b );

            if ( $b['start_date'] === $date ) {
                $arrivals[] = $row;
            }
            if ( $b['end_date'] === $date ) {
                $departures[] = $row;
            }
            if ( in_array( $status, $this->active, true ) && $this->covers( $b, $date ) ) {
                $in_house[] = $row;
                $occ       += $b['room_qty'];
            }
        }

        if ( $units === 0 ) {
            $cell_status = 'no-calendar';
            $left        = null;
        } else {
            $left = max( 0, $units - $occ );
            if ( $blocked && $left === 0 ) {
                $cell_status = 'stop-sell';
            } elseif ( $left === 0 ) {
                $cell_status = 'full';
            } else {
                $cell_status = 'open';
            }
        }

        return [
            'date'       => $date,
            'day'        => $day_num,
            'status'     => $cell_status,
            'left'       => $left,
            'units'      => $units,
            'arrivals'   => $arrivals,
            'departures' => $departures,
            'inHouse'    => $in_house,
        ];
    }

    private function format_row( array $b ): array {
        $name = trim( $b['first_name'] . ' ' . $b['last_name'] ) ?: __( 'Guest', 'zamzam-hotel-booking' );
        return [
            'id'       => $b['id'],
            'editLink' => get_edit_post_link( $b['id'], 'raw' ) ?: '#',
            'guest'    => $name,
            'room'     => $b['room_id'] ? get_the_title( $b['room_id'] ) : __( 'Room', 'zamzam-hotel-booking' ),
            'guests'   => $b['adults'] + $b['children'],
            'status'   => $b['status'],
        ];
    }

    private function covers( array $b, string $date ): bool {
        if ( empty( $b['start_date'] ) ) {
            return false;
        }
        $s = $b['start_date'];
        $e = $b['end_date'] ?: $s;
        return $s === $e ? $date === $s : ( $date >= $s && $date < $e );
    }

    private function rooms(): array {
        if ( null !== $this->rooms ) {
            return $this->rooms;
        }
        $posts = get_posts( [
            'post_type'      => 'zamhb_accomodation',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'no_found_rows'  => true,
        ] ) ?? [];

        $out = [];
        foreach ( $posts as $p ) {
            $meta  = get_post_meta( $p->ID, 'zamhb_accomodation_metaboxes', true );
            $units = max( 1, (int) ( ( is_array( $meta ) && isset( $meta['total_rooms'] ) ) ? $meta['total_rooms'] : 1 ) );
            $out[] = [
                'id'    => (int) $p->ID,
                'title' => $p->post_title ?: __( 'Untitled Room', 'zamzam-hotel-booking' ),
                'units' => $units,
            ];
        }
        return $this->rooms = $out;
    }

    private function total_units( int|string $room_filter ): int {
        $total = 0;
        foreach ( $this->rooms() as $r ) {
            if ( $room_filter === 'all' || $r['id'] === $room_filter ) {
                $total += $r['units'];
            }
        }
        return $total;
    }

    private function bookings(): array {
        if ( null !== $this->bookings ) {
            return $this->bookings;
        }
        $q = new \WP_Query( [
            'post_type'      => 'zamhb_booking',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'no_found_rows'  => true,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );
        $out = [];
        foreach ( $q->posts as $p ) {
            $m = get_post_meta( $p->ID, 'zamhb_booking_metaboxes', true );
            $m = is_array( $m ) ? $m : [];

            $c = get_post_meta( $p->ID, 'zamhb_booking_customer_details_metaboxes', true );
            $c = is_array( $c ) ? $c : [];

            $out[] = [
                'id'         => $p->ID,
                'status'     => $m['booking_status'] ?? $p->post_status,
                'room_id'    => (int) ( $m['booking_accomodation_id'] ?? 0 ),
                'start_date' => $m['booking_start_date'] ?? '',
                'end_date'   => $m['booking_end_date']   ?? '',
                'room_qty'   => max( 1, (int) ( $m['room_quantity'] ?? 1 ) ),
                'adults'     => (int) ( $m['adult_quantity']    ?? 0 ),
                'children'   => (int) ( $m['children_quantity'] ?? 0 ),
                'first_name' => $c['first_name'] ?? ( $m['first_name'] ?? '' ),
                'last_name'  => $c['last_name']  ?? ( $m['last_name']  ?? '' ),
            ];
        }
        wp_reset_postdata();
        return $this->bookings = $out;
    }

    private function filter_bookings( array $bookings, int|string $room_filter, string $status_filter ): array {
        return array_values( array_filter( $bookings, function ( $b ) use ( $room_filter, $status_filter ) {
            if ( $room_filter !== 'all' && $b['room_id'] !== $room_filter ) {
                return false;
            }
            if ( $status_filter !== 'all' && $b['status'] !== $status_filter ) {
                return false;
            }
            return true;
        } ) );
    }
}
