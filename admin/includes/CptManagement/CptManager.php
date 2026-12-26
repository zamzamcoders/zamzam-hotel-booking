<?php
namespace Zamhb\Admin\CptManagement;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CptManager {

    public function __construct() {
        $this->load_post_types();
        $this->init_global_cpt_filters();
    }

    private function load_post_types() {
        $base_dir = __DIR__ . '/';

        // Include and instantiate modernized OOP components
        if ( file_exists( $base_dir . 'RoomCore/RoomCore.php' ) ) {
            require_once $base_dir . 'RoomCore/RoomCore.php';
            new \Zamhb\Admin\PostTypes\RoomCore();
        }

        if ( file_exists( $base_dir . 'BookingRequest/BookingRequest.php' ) ) {
            require_once $base_dir . 'BookingRequest/BookingRequest.php';
            new \Zamhb\Admin\PostTypes\BookingRequest();
        }

        if ( file_exists( $base_dir . 'BookingCore/BookingCore.php' ) ) {
            require_once $base_dir . 'BookingCore/BookingCore.php';
            new \Zamhb\Admin\PostTypes\BookingCore();
        }

        if ( file_exists( $base_dir . 'CouponCore/CouponCore.php' ) ) {
            require_once $base_dir . 'CouponCore/CouponCore.php';
            new \Zamhb\Admin\PostTypes\CouponCore();
        }

        if ( file_exists( $base_dir . 'SessionCore/SessionCore.php' ) ) {
            require_once $base_dir . 'SessionCore/SessionCore.php';
            new \Zamhb\Admin\PostTypes\SessionCore();
        }

        if ( file_exists( $base_dir . 'ServiceCore/ServiceCore.php' ) ) {
            require_once $base_dir . 'ServiceCore/ServiceCore.php';
            new \Zamhb\Admin\PostTypes\ServiceCore();
        }

        if ( file_exists( $base_dir . 'PaymentCore/PaymentCore.php' ) ) {
            require_once $base_dir . 'PaymentCore/PaymentCore.php';
            new \Zamhb\Admin\PostTypes\PaymentCore();
        }

        // Include other legacy files if any remain
        $legacy_files = [];

        foreach ( $legacy_files as $file ) {
            if ( file_exists( $base_dir . $file ) ) {
                include_once $base_dir . $file;
            }
        }
    }

    private function init_global_cpt_filters() {
        // State requirement validator
        add_filter( 'zamhb_check_state_requirement', [ $this, 'check_state_requirement' ] );

        // Protected CPTs filter
        add_filter( 'zamhb_protected_cpts', [ $this, 'get_protected_cpts' ] );

        // Title storage security
        add_filter( 'wp_insert_post_data', [ $this, 'secure_title_storage' ], 99 );

        // Title display security
        add_filter( 'the_title', [ $this, 'secure_title_display' ], 10, 2 );

        // Admin Edit Post Link Nonce
        add_action( 'plugins_loaded', function() {
            add_filter( 'get_edit_post_link', [ $this, 'add_edit_post_nonce' ], 10, 3 );
        } );
    }

    public function check_state_requirement( $value ) {
        if ( ! empty( $value ) ) {
            return;
        }

        $country = '';
        $metabox_keys = array(
            'zamhb_booking_customer_details_metaboxes',
            'zamhb_payment_customer_details_metaboxes',
        );

        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Metabox save verifies the nonce before this validation callback.
        foreach ( $metabox_keys as $key ) {
            if ( isset( $_POST[ $key ]['country'] ) ) {
                $country = sanitize_text_field( wp_unslash( $_POST[ $key ]['country'] ) );
                break;
            }
        }
        // phpcs:enable WordPress.Security.NonceVerification.Missing

        if ( '' !== $country && class_exists( 'ZAMHB_Helper' ) && ! \ZAMHB_Helper::zamhb_country_has_states( $country ) ) {
            return;
        }

        return esc_html__( 'This field is required.', 'zamzam-hotel-booking' );
    }

    public function get_protected_cpts() {
        return array(
            'zamhb_accomodation',
            'zamhb_coupon',
            'zamhb_service',
            'zamhb_session',
            'zamhb_bkg_request',
        );
    }

    public function process_title_markup( $title ) {
        return trim( wp_kses_post( (string) $title ) );
    }

    public function secure_title_storage( $data ) {
        if ( ! isset( $data['post_type'], $data['post_title'] ) ) {
            return $data;
        }
        if ( ! in_array( $data['post_type'], $this->get_protected_cpts(), true ) ) {
            return $data;
        }
        $data['post_title'] = $this->process_title_markup( $data['post_title'] );
        return $data;
    }

    public function secure_title_display( $title, $post_id = null ) {
        if ( ! $post_id ) {
            return $title;
        }
        if ( ! in_array( get_post_type( $post_id ), $this->get_protected_cpts(), true ) ) {
            return $title;
        }
        return $this->process_title_markup( $title );
    }

    public function add_edit_post_nonce( $link, $post_id, $context ) {
        $protected = [ 'zamhb_booking', 'zamhb_payment', 'zamhb_coupon', 'zamhb_bkg_request', 'zamhb_service', 'zamhb_session' ];
        if ( in_array( get_post_type( $post_id ), $protected, true ) && class_exists( 'ZAMHB_Helper' ) ) {
            $secure_action = \ZAMHB_Helper::generate_secure_nonce_action( 'zamhb_global_nonce_action' );
            $link = add_query_arg( 'nonce', wp_create_nonce( $secure_action ), $link );
        }
        return $link;
    }
}
