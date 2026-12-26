<?php
namespace Zamhb\Admin\Dashboard;

use WP_REST_Server;
use WP_REST_Request;

if ( ! defined( 'ABSPATH' ) ) exit;

class DashboardRest {
    const NS = 'zamhb/v1';

    public function register_routes(): void {
        register_rest_route( self::NS, '/dashboard/stats', [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => function ( WP_REST_Request $r ) {
                $start = sanitize_text_field( (string) ( $r->get_param( 'start_date' ) ?? '' ) );
                $end   = sanitize_text_field( (string) ( $r->get_param( 'end_date' ) ?? '' ) );
                $room  = sanitize_text_field( (string) ( $r->get_param( 'room_id' ) ?? 'all' ) );
                return rest_ensure_response( ( new DashboardData() )->get_all( $start, $end, $room ) );
            },
            'permission_callback' => fn() => current_user_can( 'manage_options' ),
        ] );

        register_rest_route( self::NS, '/dashboard/frontdesk', [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => function ( WP_REST_Request $r ) {
                $day = sanitize_text_field( (string) ( $r->get_param( 'day' ) ?? 'today' ) );
                return rest_ensure_response( ( new DashboardData() )->get_movement( $day ) );
            },
            'permission_callback' => fn() => current_user_can( 'manage_options' ),
        ] );
    }
}
