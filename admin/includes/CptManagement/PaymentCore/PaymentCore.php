<?php
namespace Zamhb\Admin\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PaymentCore {

    private $post_type = 'zamhb_payment';

    public function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_filter( 'manage_' . $this->post_type . '_posts_columns', [ $this, 'set_custom_columns' ] );
        add_action( 'manage_' . $this->post_type . '_posts_custom_column', [ $this, 'render_custom_column' ], 10, 2 );
        add_filter( 'post_row_actions', [ $this, 'add_view_payment_data_link' ], 10, 2 );
        add_action( 'admin_init', [ $this, 'include_metaboxes' ] );
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Payments', 'Post type general name', 'zamzam-hotel-booking' ),
            'singular_name'         => _x( 'Payment', 'Post type singular name', 'zamzam-hotel-booking' ),
            'menu_name'             => _x( 'Payments', 'Admin Menu text', 'zamzam-hotel-booking' ),
            'name_admin_bar'        => _x( 'Payment', 'Add New on Toolbar', 'zamzam-hotel-booking' ),
            'add_new'               => __( 'Add New', 'zamzam-hotel-booking' ),
            'add_new_item'          => __( 'Add New Payment', 'zamzam-hotel-booking' ),
            'new_item'              => __( 'New Payment', 'zamzam-hotel-booking' ),
            'edit_item'             => __( 'Edit Payment', 'zamzam-hotel-booking' ),
            'view_item'             => __( 'View Payment', 'zamzam-hotel-booking' ),
            'all_items'             => __( 'All Payments', 'zamzam-hotel-booking' ),
            'search_items'          => __( 'Search Payments', 'zamzam-hotel-booking' ),
            'parent_item_colon'     => __( 'Parent Payments:', 'zamzam-hotel-booking' ),
            'not_found'             => __( 'No payments found.', 'zamzam-hotel-booking' ),
            'not_found_in_trash'    => __( 'No payments found in Trash.', 'zamzam-hotel-booking' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => 'edit.php?post_type=zamhb_accomodation',
            'menu_icon'          => 'dashicons-building',
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'zamhb_payment' ),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'supports'           => array( '' ),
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
        $columns['amount']         = esc_html__( 'Amount', 'zamzam-hotel-booking' );
        $columns['payment_status'] = esc_html__( 'Status', 'zamzam-hotel-booking' );
        $columns['booking_id']     = esc_html__( 'Booking', 'zamzam-hotel-booking' );
        return $columns;
    }

    public function render_custom_column( $column, $post_id ) {
        $meta = get_post_meta( $post_id, 'zamhb_payment_metaboxes', true );
        if ( ! is_array( $meta ) ) {
            $meta = [];
        }

        $payment_status = get_post_status( $post_id );
        $booking_id = $meta['booking_id'] ?? '';
        $booking_status = get_post_status( $booking_id );

        $amount = 0;
        if ( class_exists( 'ZAMHB_Core' ) ) {
            $hotel_core = new \ZAMHB_Core();
            $amount = $hotel_core->zamhb_price( $meta['amount'] ?? 0 );
        }

        switch ( $column ) {
            case 'amount':
                echo '<a href="' . esc_url( get_edit_post_link( $post_id ) ) . '"><div class="order-amount"><span>' . wp_kses_post( $amount ) . '</span></div></a>';
                break;
            case 'payment_status':
                echo '<a href="' . esc_url( get_edit_post_link( $post_id ) ) . '"><mark class="order-status status-' . esc_attr( $payment_status ) . '"><span>' . esc_html( $payment_status ) . '</span></mark></a>';
                break;
            case 'booking_id':
                $edit_url = get_edit_post_link( $booking_id );
                if ( $edit_url ) {
                    echo '<a href="' . esc_url( $edit_url ) . '"><mark class="order-status status-' . esc_attr( $booking_status ) . '"><span>#' . esc_html( $booking_id ) . '</span></mark></a>';
                }
                break;
        }
    }

    public function add_view_payment_data_link( $actions, $post ) {
        if ( $post->post_type === $this->post_type ) {
            unset( $actions['view'] );
            unset( $actions['inline'] );
            unset( $actions['edit'] );
        }
        return $actions;
    }

    public function include_metaboxes() {
        $file = __DIR__ . '/metaboxes.php';
        if ( file_exists( $file ) ) {
            include_once $file;
        }
    }
}
