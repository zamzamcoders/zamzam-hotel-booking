<?php
namespace Zamhb\Admin\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BookingCore {

    private $post_type = 'zamhb_booking';

    public function __construct() {
        $this->init_hooks();
        $this->include_dependencies();
    }

    private function init_hooks() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_filter( 'manage_' . $this->post_type . '_posts_columns', [ $this, 'set_custom_columns' ] );
        add_action( 'manage_' . $this->post_type . '_posts_custom_column', [ $this, 'render_custom_column' ], 10, 2 );
    }

    private function include_dependencies() {
        $dir = __DIR__ . '/';
        if ( file_exists( $dir . 'hooks.php' ) ) {
            include_once $dir . 'hooks.php';
        }
        if ( file_exists( $dir . 'metaboxes.php' ) ) {
            include_once $dir . 'metaboxes.php';
        }
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Bookings', 'Post type general name', 'zamzam-hotel-booking' ),
            'singular_name'         => _x( 'Booking', 'Post type singular name', 'zamzam-hotel-booking' ),
            'menu_name'             => _x( 'Bookings', 'Admin Menu text', 'zamzam-hotel-booking' ),
            'name_admin_bar'        => _x( 'Booking', 'Add New on Toolbar', 'zamzam-hotel-booking' ),
            'add_new'               => __( 'Add New', 'zamzam-hotel-booking' ),
            'add_new_item'          => __( 'Add New Booking', 'zamzam-hotel-booking' ),
            'new_item'              => __( 'New Booking', 'zamzam-hotel-booking' ),
            'edit_item'             => __( 'Edit Booking', 'zamzam-hotel-booking' ),
            'view_item'             => __( 'View Booking', 'zamzam-hotel-booking' ),
            'all_items'             => __( 'All Bookings', 'zamzam-hotel-booking' ),
            'search_items'          => __( 'Search Bookings', 'zamzam-hotel-booking' ),
            'parent_item_colon'     => __( 'Parent Bookings:', 'zamzam-hotel-booking' ),
            'not_found'             => __( 'No bookings found.', 'zamzam-hotel-booking' ),
            'not_found_in_trash'    => __( 'No bookings found in Trash.', 'zamzam-hotel-booking' ),
            'featured_image'        => _x( 'Booking Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'archives'              => _x( 'Booking archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'zamzam-hotel-booking' ),
            'insert_into_item'      => _x( 'Insert into booking', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'zamzam-hotel-booking' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this booking', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'zamzam-hotel-booking' ),
            'filter_items_list'     => _x( 'Filter bookings list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'zamzam-hotel-booking' ),
            'items_list_navigation' => _x( 'Bookings list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'zamzam-hotel-booking' ),
            'items_list'            => _x( 'Bookings list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'zamzam-hotel-booking' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => 'edit.php?post_type=zamhb_accomodation',
            'menu_icon'          => 'dashicons-building',
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'zamhb_booking' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'supports'           => array( 'title', 'editor' ),
        );

        if ( function_exists( 'zamhb_admin_post_type_capabilities' ) ) {
            $args['capabilities'] = zamhb_admin_post_type_capabilities( $this->post_type );
            $args['map_meta_cap'] = true;
        }

        if ( function_exists( 'zamhb_private_post_type_args' ) ) {
            $args = array_merge( $args, zamhb_private_post_type_args() );
        }

        register_post_type( $this->post_type, $args );
    }

    public function set_custom_columns( $columns ) {
        $new_columns = [];
        foreach ( $columns as $key => $value ) {
            if ( $key === 'date' ) {
                $new_columns['booking_customer'] = esc_html__( 'Customer', 'zamzam-hotel-booking' );
                $new_columns['booking_start_date'] = esc_html__( 'Start Date', 'zamzam-hotel-booking' );
                $new_columns['booking_end_date'] = esc_html__( 'End Date', 'zamzam-hotel-booking' );
                $new_columns['booking_time_slot'] = esc_html__( 'Time Slot', 'zamzam-hotel-booking' );
                $new_columns['booking_status'] = esc_html__( 'Booking Status', 'zamzam-hotel-booking' );
                $new_columns['room_quantity'] = esc_html__( 'Booked Rooms', 'zamzam-hotel-booking' );
            }
            $new_columns[ $key ] = $value;
        }
        return $new_columns;
    }

    public function render_custom_column( $column, $post_id ) {
        $meta = get_post_meta( $post_id, 'zamhb_booking_metaboxes', true );
        if ( ! is_array( $meta ) ) {
            $meta = [];
        }

        $time_slot = '';
        if ( ! empty( $meta['booking_start_time'] ) && ! empty( $meta['booking_end_time'] ) && function_exists( 'ZAMHB_Helper::format_to_wp_time' ) ) {
            $time_slot = \ZAMHB_Helper::format_to_wp_time( $meta['booking_start_time'] ) . ' - ' . \ZAMHB_Helper::format_to_wp_time( $meta['booking_end_time'] );
        }

        $room_qty = $meta['room_quantity'] ?? '';

        $customer_meta = get_post_meta( $post_id, 'zamhb_booking_customer_details_metaboxes', true );
        $first_name = ! empty( $customer_meta['first_name'] ) ? $customer_meta['first_name'] : '';
        $last_name = ! empty( $customer_meta['last_name'] ) ? $customer_meta['last_name'] : '';
        $order_id = $meta['order_id'] ?? '';

        if ( class_exists( 'WooCommerce' ) && ( empty( $first_name ) || empty( $last_name ) ) ) {
            $order = wc_get_order( $order_id );
            if ( $order ) {
                $first_name = $order->get_billing_first_name();
                $last_name = $order->get_billing_last_name();
            }
        }

        $customer_full_name = trim( $first_name . ' ' . $last_name );

        switch ( $column ) {
            case 'booking_customer':
                echo esc_html( $customer_full_name );
                break;
            case 'booking_start_date':
                echo esc_html( \ZAMHB_Helper::zamhb_format_date( $meta['booking_start_date'] ?? '' ) );
                break;
            case 'booking_end_date':
                echo esc_html( \ZAMHB_Helper::zamhb_format_date( $meta['booking_end_date'] ?? '' ) );
                break;
            case 'booking_time_slot':
                echo esc_html( $time_slot );
                break;
            case 'room_quantity':
                echo esc_html( $room_qty );
                break;
            case 'booking_status':
                $status = $meta['booking_status'] ?? '';
                $edit_url = get_edit_post_link( $post_id );
                printf(
                    '<a href="%s"><mark class="order-status status-%s tips"><span>%s</span></mark></a>',
                    esc_url( $edit_url ),
                    esc_attr( $status ),
                    esc_html( $status )
                );
                break;
        }
    }
}
