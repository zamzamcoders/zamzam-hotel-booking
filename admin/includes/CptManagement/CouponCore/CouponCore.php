<?php
namespace Zamhb\Admin\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CouponCore {

    private $post_type = 'zamhb_coupon';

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
        if ( file_exists( $dir . 'metaboxes.php' ) ) {
            include_once $dir . 'metaboxes.php';
        }
    }

    public function register_post_type() {
        $labels = array(
            'name'                  => _x( 'Coupons', 'Post type general name', 'zamzam-hotel-booking' ),
            'singular_name'         => _x( 'Coupon', 'Post type singular name', 'zamzam-hotel-booking' ),
            'menu_name'             => _x( 'Coupons', 'Admin Menu text', 'zamzam-hotel-booking' ),
            'name_admin_bar'        => _x( 'Coupon', 'Add New on Toolbar', 'zamzam-hotel-booking' ),
            'add_new'               => __( 'Add New', 'zamzam-hotel-booking' ),
            'add_new_item'          => __( 'Add New Coupon', 'zamzam-hotel-booking' ),
            'new_item'              => __( 'New Coupon', 'zamzam-hotel-booking' ),
            'edit_item'             => __( 'Edit Coupon', 'zamzam-hotel-booking' ),
            'view_item'             => __( 'View Coupon', 'zamzam-hotel-booking' ),
            'all_items'             => __( 'All Coupons', 'zamzam-hotel-booking' ),
            'search_items'          => __( 'Search Coupons', 'zamzam-hotel-booking' ),
            'parent_item_colon'     => __( 'Parent Coupons:', 'zamzam-hotel-booking' ),
            'not_found'             => __( 'No coupons found.', 'zamzam-hotel-booking' ),
            'not_found_in_trash'    => __( 'No coupons found in Trash.', 'zamzam-hotel-booking' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => 'edit.php?post_type=zamhb_accomodation',
            'menu_icon'          => 'dashicons-tickets_alt',
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'zamhb_coupon' ),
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
                $new_columns['coupon_code'] = esc_html__( 'Coupon Code', 'zamzam-hotel-booking' );
                $new_columns['coupon_amount'] = esc_html__( 'Amount', 'zamzam-hotel-booking' );
                $new_columns['coupon_expiry'] = esc_html__( 'Expiry Date', 'zamzam-hotel-booking' );
                $new_columns['coupon_usage'] = esc_html__( 'Usage Limit', 'zamzam-hotel-booking' );
            }
            $new_columns[ $key ] = $value;
        }
        return $new_columns;
    }

    public function render_custom_column( $column, $post_id ) {
        $meta = get_post_meta( $post_id, 'zamhb_coupon_metaboxes', true );
        if ( ! is_array( $meta ) ) {
            $meta = [];
        }

        $coupon_code   = $meta['coupon_code'] ?? '';
        $amount        = $meta['amount'] ?? '';
        $expiry_date   = $meta['expiry_date'] ?? '';
        $usage_limit   = $meta['usage_limit'] ?? '';

        switch ( $column ) {
            case 'coupon_code':
                echo esc_html( $coupon_code );
                break;
            case 'coupon_amount':
                echo esc_html( $amount );
                break;
            case 'coupon_expiry':
                echo esc_html( \ZAMHB_Helper::zamhb_format_date( $expiry_date ) );
                break;
            case 'coupon_usage':
                echo esc_html( $usage_limit );
                break;
        }
    }
}
