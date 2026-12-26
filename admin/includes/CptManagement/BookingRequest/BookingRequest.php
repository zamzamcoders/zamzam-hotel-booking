<?php
namespace Zamhb\Admin\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BookingRequest {

    private $post_type = 'zamhb_bkg_request';

    public function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_filter( 'post_row_actions', [ $this, 'modify_row_actions' ], 10, 2 );
        add_filter( 'manage_' . $this->post_type . '_posts_columns', [ $this, 'set_custom_columns' ] );
        add_action( 'manage_' . $this->post_type . '_posts_custom_column', [ $this, 'render_custom_column' ], 10, 2 );

        if ( class_exists( 'ZAMHB' ) ) {
            add_action( 'init', [ $this, 'register_metaboxes' ], 20 );
        }
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Booking Requests', 'Post type general name', 'zamzam-hotel-booking' ),
            'singular_name'         => _x( 'Booking Request', 'Post type singular name', 'zamzam-hotel-booking' ),
            'menu_name'             => _x( 'Booking Requests', 'Admin Menu text', 'zamzam-hotel-booking' ),
            'name_admin_bar'        => _x( 'Booking Request', 'Add New on Toolbar', 'zamzam-hotel-booking' ),
            'add_new'               => __( 'Add New', 'zamzam-hotel-booking' ),
            'add_new_item'          => __( 'Add New Booking Request', 'zamzam-hotel-booking' ),
            'new_item'              => __( 'New Booking Request', 'zamzam-hotel-booking' ),
            'edit_item'             => __( 'Edit Booking Request', 'zamzam-hotel-booking' ),
            'view_item'             => __( 'View Booking Request', 'zamzam-hotel-booking' ),
            'all_items'             => __( 'All Booking Requests', 'zamzam-hotel-booking' ),
            'search_items'          => __( 'Search Booking Requests', 'zamzam-hotel-booking' ),
            'parent_item_colon'     => __( 'Parent Booking Requests:', 'zamzam-hotel-booking' ),
            'not_found'             => __( 'No booking requests found.', 'zamzam-hotel-booking' ),
            'not_found_in_trash'    => __( 'No booking requests found in Trash.', 'zamzam-hotel-booking' ),
            'featured_image'        => _x( 'Booking Request Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'zamzam-hotel-booking' ),
            'archives'              => _x( 'Booking Request archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'zamzam-hotel-booking' ),
            'insert_into_item'      => _x( 'Insert into booking request', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'zamzam-hotel-booking' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this booking request', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'zamzam-hotel-booking' ),
            'filter_items_list'     => _x( 'Filter booking requests list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'zamzam-hotel-booking' ),
            'items_list_navigation' => _x( 'Booking Requests list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'zamzam-hotel-booking' ),
            'items_list'            => _x( 'Booking Requests list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'zamzam-hotel-booking' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => false,
            'menu_icon'          => 'dashicons-building',
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'zamhb_bkg_request' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'supports'           => array( 'title' ),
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

    public function modify_row_actions( $actions, $post ) {
        if ( $post->post_type === $this->post_type ) {
            unset( $actions['view'] );
        }
        return $actions;
    }

    public function register_metaboxes() {
        $customer_prefix = 'zamhb_booking_request_customer_metaboxes';
        \ZAMHB::createMetabox( $customer_prefix, [
            'title'           => esc_html__( 'Customer Details', 'zamzam-hotel-booking' ),
            'post_type'       => $this->post_type,
            'data_type'       => 'serialize',
            'context'         => 'advanced',
            'show_restore'    => false,
            'enqueue_webfont' => true,
            'async_webfont'   => false,
            'output_css'      => true,
            'nav'             => 'inline',
            'theme'           => 'light',
        ] );

        \ZAMHB::createSection( $customer_prefix, [
            'title'  => '',
            'fields' => [
                [ 'id' => 'name', 'type' => 'text', 'title' => esc_html__( 'Name', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'email', 'type' => 'text', 'title' => esc_html__( 'Email', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'phone', 'type' => 'text', 'title' => esc_html__( 'Phone', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'message', 'type' => 'textarea', 'title' => esc_html__( 'Message', 'zamzam-hotel-booking' ) ],
            ]
        ] );

        $options_prefix = 'zamhb_booking_request_metaboxes';
        \ZAMHB::createMetabox( $options_prefix, [
            'title'           => esc_html__( 'Booking Options', 'zamzam-hotel-booking' ),
            'post_type'       => $this->post_type,
            'data_type'       => 'serialize',
            'context'         => 'advanced',
            'show_restore'    => false,
            'enqueue_webfont' => true,
            'async_webfont'   => false,
            'output_css'      => true,
            'nav'             => 'inline',
            'theme'           => 'light',
        ] );

        \ZAMHB::createSection( $options_prefix, [
            'title'  => '',
            'fields' => [
                [
                    'id'          => 'booking_status',
                    'type'        => 'select',
                    'title'       => esc_html__( 'Booking Status', 'zamzam-hotel-booking' ),
                    'placeholder' => esc_html__( 'Select an option', 'zamzam-hotel-booking' ),
                    'options'     => $this->get_order_statuses(),
                ],
                [
                    'id'          => 'order_id',
                    'type'        => 'text',
                    'title'       => esc_html__( 'Booking Order Id', 'zamzam-hotel-booking' ),
                    'class'       => 'hidden-metabox'
                ],
                [
                    'id'          => 'booking_accomodation_id',
                    'type'        => 'select',
                    'title'       => esc_html__( 'Accomodation', 'zamzam-hotel-booking' ),
                    'options'     => 'posts',
                    'query_args'  => [
                        'post_type'      => 'zamhb_accomodation',
                        'posts_per_page' => -1,
                    ],
                ],
                [
                    'id'    => 'booking_start_date',
                    'type'  => 'datetime',
                    'title' => esc_html__( 'Start Date', 'zamzam-hotel-booking' ),
                    'settings' => [ 'altFormat' => 'F j, Y', 'dateFormat' => 'Y-m-d' ],
                ],
                [
                    'id'    => 'booking_end_date',
                    'type'  => 'datetime',
                    'title' => esc_html__( 'End Date', 'zamzam-hotel-booking' ),
                    'settings' => [ 'altFormat' => 'F j, Y', 'dateFormat' => 'Y-m-d' ],
                ],
                [ 'id' => 'dates', 'type' => 'text', 'title' => esc_html__( 'Dates', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'booking_start_time', 'type' => 'text', 'title' => esc_html__( 'Start Time', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'booking_end_time', 'type' => 'text', 'title' => esc_html__( 'End Time', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'room_quantity', 'type' => 'text', 'title' => esc_html__( 'Room Quantity', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'extra_bed_quantity', 'type' => 'text', 'title' => esc_html__( 'Extra Bed Quantity', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'adult_quantity', 'type' => 'text', 'title' => esc_html__( 'Adult Quantity', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'children_quantity', 'type' => 'text', 'title' => esc_html__( 'Children Quantity', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'details_html', 'type' => 'text', 'title' => esc_html__( 'Details Html', 'zamzam-hotel-booking' ) ],
                [ 'id' => 'extra_services_html', 'type' => 'text', 'title' => esc_html__( 'Extra Services Html', 'zamzam-hotel-booking' ) ],
                [
                    'id'     => 'extra_services',
                    'type'   => 'group',
                    'title'  => esc_html__( 'Extra Services', 'zamzam-hotel-booking' ),
                    'fields' => [
                        [
                            'id'      => 'id',
                            'type'    => 'select',
                            'title'   => esc_html__( 'Service', 'zamzam-hotel-booking' ),
                            'options' => $this->get_extra_services(),
                        ],
                        [ 'id' => 'quantity', 'type' => 'text', 'title' => esc_html__( 'Quantity', 'zamzam-hotel-booking' ) ],
                    ],
                ],
            ]
        ] );
    }

    private function get_order_statuses() {
        return [
            'pending'    => esc_html__( 'Pending Payment', 'zamzam-hotel-booking' ),
            'processing' => esc_html__( 'Processing', 'zamzam-hotel-booking' ),
            'on-hold'    => esc_html__( 'On hold', 'zamzam-hotel-booking' ),
            'completed'  => esc_html__( 'Completed', 'zamzam-hotel-booking' ),
            'cancelled'  => esc_html__( 'Cancelled', 'zamzam-hotel-booking' ),
            'refunded'   => esc_html__( 'Refunded', 'zamzam-hotel-booking' ),
            'failed'     => esc_html__( 'Failed', 'zamzam-hotel-booking' )
        ];
    }

    private function get_extra_services() {
        $booking_id = get_the_ID();
        if ( ! $booking_id ) return [];

        $request_meta = get_post_meta( $booking_id, 'zamhb_booking_request_metaboxes', true );
        if ( empty( $request_meta['booking_accomodation_id'] ) ) return [];

        $accom_meta = get_post_meta( $request_meta['booking_accomodation_id'], 'zamhb_accomodation_metaboxes', true );
        $service_ids = ! empty( $accom_meta['accomodation_services'] ) ? $accom_meta['accomodation_services'] : [];

        $services = [];
        if ( is_array( $service_ids ) ) {
            foreach ( $service_ids as $id ) {
                $services[ $id ] = get_the_title( $id );
            }
        }
        return $services;
    }

    public function set_custom_columns( $columns ) {
        $new_columns = [];
        foreach ( $columns as $key => $value ) {
            if ( $key === 'date' ) {
                $new_columns['booking_start_date'] = esc_html__( 'Start Date', 'zamzam-hotel-booking' );
                $new_columns['booking_end_date']   = esc_html__( 'End Date', 'zamzam-hotel-booking' );
                $new_columns['room_quantity']      = esc_html__( 'Booked Rooms', 'zamzam-hotel-booking' );
                $new_columns['booking_status']     = esc_html__( 'Booking Status', 'zamzam-hotel-booking' );
            }
            $new_columns[ $key ] = $value;
        }
        return $new_columns;
    }

    public function render_custom_column( $column, $post_id ) {
        $meta = get_post_meta( $post_id, 'zamhb_booking_request_metaboxes', true );
        if ( ! is_array( $meta ) ) return;

        switch ( $column ) {
            case 'booking_start_date':
                echo esc_html( \ZAMHB_Helper::zamhb_format_date( $meta['booking_start_date'] ?? '' ) );
                break;
            case 'booking_end_date':
                echo esc_html( \ZAMHB_Helper::zamhb_format_date( $meta['booking_end_date'] ?? '' ) );
                break;
            case 'room_quantity':
                echo esc_html( $meta['room_quantity'] ?? '0' );
                break;
            case 'booking_status':
                $status = $meta['booking_status'] ?? 'pending';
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
