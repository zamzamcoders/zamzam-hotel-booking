<?php
namespace Zamhb\Admin\Calendar;

use WP_REST_Server;
use WP_REST_Request;

if ( ! defined( 'ABSPATH' ) ) exit;

class CalendarRest {
    const NS = 'zamhb/v1';

    public function register_routes(): void {
        register_rest_route( self::NS, '/calendar/month', [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => function ( WP_REST_Request $r ) {
                $month  = sanitize_text_field( (string) ( $r->get_param( 'month' ) ?? '' ) );
                $room   = sanitize_text_field( (string) ( $r->get_param( 'room_id' ) ?? 'all' ) );
                $status = sanitize_text_field( (string) ( $r->get_param( 'status' ) ?? 'all' ) );
                return rest_ensure_response( ( new CalendarData() )->get_month( $month, $room, $status ) );
            },
            'permission_callback' => fn() => current_user_can( 'manage_options' ),
        ] );
    }
}
