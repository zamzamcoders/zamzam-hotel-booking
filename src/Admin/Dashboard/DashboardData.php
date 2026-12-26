<?php
namespace Zamhb\Admin\Dashboard;

if ( ! defined( 'ABSPATH' ) ) exit;

class DashboardData {
    private array  $active    = [ 'processing', 'completed', 'on-hold', 'deposit-payment' ];
    private array  $confirmed = [ 'processing', 'completed', 'deposit-payment' ];
    private array  $excluded  = [ 'cancelled', 'refunded', 'failed', 'trash' ];
    private ?array $bookings  = null;
    private ?array $rooms     = null;
    private string $today;

    public function __construct() {
        $this->today = current_time( 'Y-m-d' );
    }

    public function get_all( string $start_date = '', string $end_date = '', string $room_id = 'all' ): array {
        $default_start = gmdate( 'Y-m-01', strtotime( $this->today ) );
        $default_end   = gmdate( 'Y-m-t', strtotime( $this->today ) );

        $start = $this->valid_date( $start_date ) ? $start_date : $default_start;
        $end   = $this->valid_date( $end_date ) ? $end_date : $default_end;
        if ( $end < $start ) {
            $end = $start;
        }

        $room_filter = ( $room_id !== '' && $room_id !== 'all' && is_numeric( $room_id ) )
            ? (int) $room_id
            : 'all';

        $all_bookings = $this->bookings();
        $bookings     = $this->filter_bookings_by_room( $all_bookings, $room_filter );

        return [
            'today'           => $this->today,
            'filters'         => [
                'startDate' => $start,
                'endDate'   => $end,
                'roomId'    => $room_filter === 'all' ? 'all' : (string) $room_filter,
            ],
            'rooms'           => $this->rooms(),
            'currency'        => $this->currency(),
            'kpis'            => $this->kpis( $bookings, $start, $end, $room_filter ),
            'next14Nights'    => $this->next_14_nights( $bookings, $room_filter ),
            'recentBookings'  => $this->recent( $bookings ),
            'arrivalsToday'   => $this->movement_list( $bookings, 'arrival' ),
            'departuresToday' => $this->movement_list( $bookings, 'departure' ),
        ];
    }

    public function get_movement( string $day ): array {
        $date = match ( $day ) {
            'tomorrow'  => gmdate( 'Y-m-d', strtotime( '+1 day', strtotime( $this->today ) ) ),
            'yesterday' => gmdate( 'Y-m-d', strtotime( '-1 day', strtotime( $this->today ) ) ),
            default     => $this->today,
        };
        $arrivals   = [];
        $departures = [];
        foreach ( $this->bookings() as $b ) {
            if ( $b['start_date'] === $date ) $arrivals[]   = $b;
            if ( $b['end_date']   === $date ) $departures[] = $b;
        }
        return compact( 'arrivals', 'departures', 'date' );
    }

    private function valid_date( string $date ): bool {
        return (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date );
    }

    private function currency(): array {
        $s        = get_option( 'zamhb_settings', [] );
        $symbol   = ! empty( $s['currency_symbol'] ) ? $s['currency_symbol'] : '$';
        $position = ! empty( $s['currency_position'] ) ? $s['currency_position'] : 'left';
        return [ 'symbol' => $symbol, 'position' => $position ];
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

            $first_name = $c['first_name'] ?? ( $m['first_name'] ?? '' );
            $last_name  = $c['last_name']  ?? ( $m['last_name']  ?? '' );

            $out[] = [
                'id'          => $p->ID,
                'post_date'   => get_post_time( 'Y-m-d', false, $p ),
                'status'      => $m['booking_status'] ?? $p->post_status,
                'room_id'     => (int) ( $m['booking_accomodation_id'] ?? 0 ),
                'start_date'  => $m['booking_start_date'] ?? '',
                'end_date'    => $m['booking_end_date']   ?? '',
                'total_price' => (float) ( $m['total_price'] ?? 0 ),
                'room_qty'    => max( 1, (int) ( $m['room_quantity'] ?? 1 ) ),
                'adults'      => (int) ( $m['adult_quantity']    ?? 0 ),
                'children'    => (int) ( $m['children_quantity'] ?? 0 ),
                'first_name'  => $first_name,
                'last_name'   => $last_name,
            ];
        }
        wp_reset_postdata();
        return $this->bookings = $out;
    }

    private function filter_bookings_by_room( array $bookings, int|string $room_filter ): array {
        if ( $room_filter === 'all' ) {
            return $bookings;
        }
        return array_values( array_filter( $bookings, fn( $b ) => $b['room_id'] === $room_filter ) );
    }

    private function covers( array $b, string $date ): bool {
        if ( empty( $b['start_date'] ) ) {
            return false;
        }
        $s = $b['start_date'];
        $e = $b['end_date'] ?: $s;
        return $s === $e ? $date === $s : ( $date >= $s && $date < $e );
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

    private function kpis( array $bookings, string $start, string $end, int|string $room_filter ): array {
        $start_ts   = strtotime( $start );
        $end_ts     = strtotime( $end );
        $range_days = max( 1, (int) floor( ( $end_ts - $start_ts ) / 86400 ) + 1 );

        $prev_end_ts   = $start_ts - 86400;
        $prev_start_ts = $prev_end_ts - ( ( $range_days - 1 ) * 86400 );
        $prev_start    = gmdate( 'Y-m-d', $prev_start_ts );
        $prev_end      = gmdate( 'Y-m-d', $prev_end_ts );

        $taken      = 0;
        $prev_taken = 0;

        $arr_today        = 0;
        $arr_guests       = 0;
        $arr_unsettled    = 0.0;

        $dep_today        = 0;
        $dep_collect      = 0.0;

        $in_house         = 0;

        $awaiting         = 0;
        $expiring_holds   = 0;
        $hold_cutoff      = gmdate( 'Y-m-d', strtotime( '+2 days', strtotime( $this->today ) ) );

        $confirmed_ahead  = 0;
        $ahead_end        = gmdate( 'Y-m-d', strtotime( '+30 days', strtotime( $this->today ) ) );

        $revenue          = 0.0;
        $booked_nights    = 0;

        foreach ( $bookings as $b ) {
            $status = $b['status'];
            $is_excluded = in_array( $status, $this->excluded, true );

            // Bookings taken in selected range (by post_date)
            if ( ! $is_excluded ) {
                if ( $b['post_date'] >= $start && $b['post_date'] <= $end ) {
                    $taken++;
                } elseif ( $b['post_date'] >= $prev_start && $b['post_date'] <= $prev_end ) {
                    $prev_taken++;
                }
            }

            // Arriving today
            if ( ! $is_excluded && $b['start_date'] === $this->today ) {
                $arr_today++;
                $arr_guests += ( $b['adults'] + $b['children'] );
                if ( in_array( $status, [ 'pending', 'deposit-payment', 'on-hold' ], true ) ) {
                    $arr_unsettled += $b['total_price'];
                }
            }

            // Departing today
            if ( ! $is_excluded && $b['end_date'] === $this->today ) {
                $dep_today++;
                if ( in_array( $status, [ 'pending', 'deposit-payment', 'on-hold' ], true ) ) {
                    $dep_collect += $b['total_price'];
                }
            }

            // In house tonight
            if ( in_array( $status, $this->active, true ) && $this->covers( $b, $this->today ) ) {
                $in_house++;
            }

            // Awaiting confirmation
            if ( in_array( $status, [ 'pending', 'on-hold' ], true ) ) {
                $awaiting++;
                if ( ! empty( $b['start_date'] ) && $b['start_date'] >= $this->today && $b['start_date'] <= $hold_cutoff ) {
                    $expiring_holds++;
                }
            }

            // Confirmed ahead (next 30 days)
            if ( in_array( $status, $this->confirmed, true ) && $b['start_date'] > $this->today && $b['start_date'] <= $ahead_end ) {
                $confirmed_ahead++;
            }

            // Revenue & booked nights in range
            if ( in_array( $status, $this->confirmed, true ) && ! empty( $b['start_date'] ) ) {
                $b_start = $b['start_date'];
                $b_end   = $b['end_date'] ?: $b_start;
                if ( $b_start <= $end && $b_end >= $start ) {
                    $revenue += $b['total_price'];
                }
            }
        }

        // Calculate occupancy & booked room-nights across the date range
        $units = $this->total_units( $room_filter );
        $total_room_nights = $units * $range_days;

        if ( $total_room_nights > 0 ) {
            for ( $i = 0; $i < $range_days; $i++ ) {
                $d = gmdate( 'Y-m-d', $start_ts + ( $i * 86400 ) );
                foreach ( $bookings as $b ) {
                    if ( in_array( $b['status'], $this->active, true ) && $this->covers( $b, $d ) ) {
                        $booked_nights += $b['room_qty'];
                    }
                }
            }
        }

        $occupancy_pct = $total_room_nights > 0
            ? (int) min( 100, round( ( $booked_nights / $total_room_nights ) * 100 ) )
            : 0;

        $adr    = $booked_nights > 0 ? round( $revenue / $booked_nights, 2 ) : 0;
        $revpar = $total_room_nights > 0 ? round( $revenue / $total_room_nights, 2 ) : 0;

        $taken_delta = null;
        if ( $prev_taken > 0 ) {
            $pct         = (int) round( ( ( $taken - $prev_taken ) / $prev_taken ) * 100 );
            $taken_delta = $pct;
        }

        return [
            'bookingsTaken' => [
                'value'     => $taken,
                'prevValue' => $prev_taken,
                'deltaPct'  => $taken_delta,
            ],
            'arrivingToday' => [
                'value'     => $arr_today,
                'guests'    => $arr_guests,
                'unsettled' => round( $arr_unsettled, 2 ),
            ],
            'departingToday' => [
                'value'   => $dep_today,
                'collect' => round( $dep_collect, 2 ),
            ],
            'inHouse' => [
                'value' => $in_house,
            ],
            'awaitingConfirmation' => [
                'value'         => $awaiting,
                'expiringHolds' => $expiring_holds,
            ],
            'confirmedAhead' => [
                'value' => $confirmed_ahead,
            ],
            'roomRevenue' => [
                'value'  => round( $revenue, 2 ),
                'adr'    => $adr,
                'revpar' => $revpar,
            ],
            'occupancy' => [
                'value'           => $occupancy_pct,
                'bookedNights'    => $booked_nights,
                'totalRoomNights' => $total_room_nights,
                'hasCalendar'     => $total_room_nights > 0,
            ],
        ];
    }

    private function next_14_nights( array $bookings, int|string $room_filter ): array {
        $units = $this->total_units( $room_filter );
        $base  = strtotime( $this->today );
        $days  = [];

        for ( $i = 0; $i < 14; $i++ ) {
            $ts   = $base + ( $i * 86400 );
            $date = gmdate( 'Y-m-d', $ts );
            $dow  = strtoupper( gmdate( 'D', $ts ) );
            $day  = gmdate( 'j', $ts );

            if ( $units === 0 ) {
                $days[] = [
                    'date'   => $date,
                    'dow'    => $dow,
                    'day'    => $day,
                    'left'   => null,
                    'status' => 'no-calendar',
                ];
                continue;
            }

            $occ     = 0;
            $blocked = false;
            foreach ( $bookings as $b ) {
                if ( $b['status'] === 'blocked' && $this->covers( $b, $date ) ) {
                    $blocked = true;
                }
                if ( in_array( $b['status'], $this->active, true ) && $this->covers( $b, $date ) ) {
                    $occ += $b['room_qty'];
                }
            }

            $left = max( 0, $units - $occ );

            if ( $blocked && $left === 0 ) {
                $status = 'blocked';
            } elseif ( $left === 0 ) {
                $status = 'fully-booked';
            } elseif ( $left <= max( 1, (int) floor( $units * 0.25 ) ) && $units > 1 ) {
                $status = 'low-stock';
            } else {
                $status = 'open';
            }

            $days[] = [
                'date'   => $date,
                'dow'    => $dow,
                'day'    => $day,
                'left'   => $left,
                'status' => $status,
            ];
        }

        return $days;
    }

    private function format_booking_row( array $b ): array {
        $name = trim( $b['first_name'] . ' ' . $b['last_name'] ) ?: __( 'Guest', 'zamzam-hotel-booking' );
        return [
            'id'       => $b['id'],
            'editLink' => get_edit_post_link( $b['id'], 'raw' ) ?: '#',
            'guest'    => $name,
            'room'     => $b['room_id'] ? get_the_title( $b['room_id'] ) : null,
            'checkIn'  => $b['start_date'],
            'checkOut' => $b['end_date'],
            'guests'   => $b['adults'] + $b['children'],
            'total'    => $b['total_price'],
            'status'   => $b['status'],
        ];
    }

    private function recent( array $bookings ): array {
        $rows = [];
        foreach ( array_slice( $bookings, 0, 10 ) as $b ) {
            $rows[] = $this->format_booking_row( $b );
        }
        return $rows;
    }

    private function movement_list( array $bookings, string $type ): array {
        $rows = [];
        foreach ( $bookings as $b ) {
            if ( in_array( $b['status'], $this->excluded, true ) ) {
                continue;
            }
            $match = $type === 'arrival'
                ? ( $b['start_date'] === $this->today )
                : ( $b['end_date'] === $this->today );

            if ( $match ) {
                $rows[] = $this->format_booking_row( $b );
            }
        }
        return $rows;
    }
}
